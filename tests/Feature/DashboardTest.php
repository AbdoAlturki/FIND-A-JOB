<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DashboardTest extends TestCase
{
    /**
     * Test the Dashboard route.
     */
    public function test_dashboard_route_is_accessible(): void
    {
        $user = User::where('email', 'admin@admin.com')->first();


        // تسجيل الدخول كمستخدم
        $this->actingAs($user);

        // اختبار الوصول إلى مسار Dashboard.index
        $response = $this->get(route('Dashboard.index'));
        $response->assertStatus(200);

      
    }
}
