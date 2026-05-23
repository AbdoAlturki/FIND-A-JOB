<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Role;
use App\Models\User;
use App\Models\Announcement;
use App\Models\Specialization;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RouteTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test the UserAdmin route is accessible.
     */
  

    

    /**
     * Test the AnnouncementManagmentAdmin route is accessible.
     */
    public function test_User_update(): void
    {
        $user = User::where('email', 'admin4@admin.com')->first();

        // إذا لم يكن هناك مستخدم مطابق، يمكنك إنشاء مستخدم مؤقتًا
        if (!$user) {
            $user = User::factory()->create([
                'id'=>1,
                'name' => 'عبد الله',
                'user_name' => 'kkkkk564',
                'role_id' => 1,
                'email' => 'admin5@admin.com',
                'password' => Hash::make('11111111'),
                'Date' => now(),
                'Phone_Number' => '23',
                'Location' => '1212332',
                'Account_Status' => 1,
            ]);
            $role = Role::factory()->create([
                'id' => '1',
                'name' => 'أدمن',
             
            ]);

            $user->role()->associate($role);   
        }

        // $responsee = $this->actingAs($user)->put(route('UserAdmin.update', [1]), [
            
        //         'name' => 'عبد الله',
        //         'user_name' => 'kkgkkgk564',
        //         'role_id' => 1,
        //         'email' => 'admgin5@admin.com',
        //         'password' => Hash::make('11111111'),
        //         'date' => '2000-2-10',
        //         'Phone_Number' => '23',
        //         'location' => 'gg',
        //         'account_status' => 1,
          
        // ]);
        $specialization=Specialization::factory()->create([
            'specialization_name' => 'u',
           
            
        ]);

        $announcement = Announcement::factory()->create([
            'user_id' => 1,
            'specialization_id'=>1,
            'announcement_status' => 1,
            'announcement_name' => 'محامي',
            'work_environment' => 1,
            'work_place' => 'طرابلس',
            
        ]);
        $response = $this->actingAs([$user,$specialization,$announcement])->put(route('AnnouncementManagment.update', [1]), [
            
            'user_id' => 1,
            'specialization_id'=>1,
            'announcement_status' => 1,
            'announcement_name' => 'محامي',
            'work_environment' => 1,
            'work_place' => 'طرابلس',
            
            
      
    ]);
        $response->assertStatus(200);
    }
}
