+ Laravel 12 API CRUD user using sanctum

1. បន្ថែម HasApiTokens ក្នុង User model
app/Models/User.php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
}
 
2. Install Sanctum
  - composer require laravel/sanctum
3. Publish config
 - php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"


4.enable zip
 composer require laravel/sanctum --prefer-source
  
  