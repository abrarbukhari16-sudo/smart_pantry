from django.http import JsonResponse
from django.urls import path
from recipes_api import views

def home(request):
   return JsonResponse({
       "status": "Django Smart Pantry API is running",
       "endpoint": "/api/suggest-recipes/?user_id=2"
   })

urlpatterns = [
   path('', home, name='home'),
   path('api/suggest-recipes/', views.suggest_recipes, name='suggest_recipes'),
]