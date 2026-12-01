from django.http import JsonResponse
from django.db import connection

def suggest_recipes(request):
   user_id = request.GET.get('user_id')
   user_item_ids = set()
   user_item_names = []
   if user_id:
       with connection.cursor() as cursor:
           cursor.execute(
               "SELECT ItemID, LOWER(TRIM(ItemName)) FROM item WHERE UserID = %s",
               [user_id]
           )
           for item_id, item_name in cursor.fetchall():
               user_item_ids.add(item_id)
               if item_name:
                   user_item_names.append(item_name)
   suggestions = []
   with connection.cursor() as cursor:
       cursor.execute("""
           SELECT r.RecipeID, r.RecipeName, r.instruction,
                  ri.ItemID, ri.RequiredAmount, i.ItemName
           FROM Recipe r
           LEFT JOIN Recipe_ingredient ri ON r.RecipeID = ri.RecipeID
           LEFT JOIN item i ON ri.ItemID = i.ItemID
           ORDER BY r.RecipeID ASC
       """)
       rows = cursor.fetchall()
   recipes_map = {}
   for recipe_id, name, instruction, req_item_id, amount, req_item_name in rows:
       if recipe_id not in recipes_map:
           recipes_map[recipe_id] = {
               'id': recipe_id,
               'name': name,
               'instruction': instruction,
               'ingredients': [],
               'matched': [],
           }
       if req_item_name:
           label = f"{req_item_name} ({amount})" if amount else req_item_name
           recipes_map[recipe_id]['ingredients'].append(label)
           clean_name = req_item_name.strip().lower()
           is_matched = (req_item_id in user_item_ids) or any(
               u_name and (u_name in clean_name or clean_name in u_name)
               for u_name in user_item_names
           )
           if is_matched and clean_name not in recipes_map[recipe_id]['matched']:
               recipes_map[recipe_id]['matched'].append(clean_name)
   for recipe in recipes_map.values():
       if recipe['matched']:
           suggestions.append(recipe)
   response = JsonResponse({'suggestions': suggestions})
   response['Access-Control-Allow-Origin'] = '*'
   return response