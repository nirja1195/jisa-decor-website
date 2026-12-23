<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEnquiryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Test Admin',
            'email' => 'admin@test.local',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }

    public function test_admin_enquiries_page_shows_data_reminders_and_modal_payload(): void
    {
        $admin = $this->createAdmin();

        $enquiry = Enquiry::create([
            'source' => 'page',
            'full_name' => 'Rohan Patel',
            'firm_name' => 'Patel Furniture',
            'email' => 'rohan@example.com',
            'phone' => '9876543210',
            'city' => 'Ahmedabad',
            'product_category' => 'Sofa',
            'message' => 'Need bulk quote for 20 sofas.',
            'status' => 'new',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.enquiries.index'));

        $response->assertStatus(200);
        $response->assertSee('Rohan Patel');
        $response->assertSee('Patel Furniture');
        $response->assertSee('Need bulk quote for 20 sofas.');
        $response->assertSee('Follow-up Reminder:');
        $response->assertSee('UNREAD');
        $response->assertSee('Not Connected');
        $response->assertSee('Not Replied');
        $response->assertSee('Step 1: New Enquiry');
        $response->assertSee('enquiryDetailModal');
    }

    public function test_admin_can_mark_enquiry_as_read_via_endpoint(): void
    {
        $admin = $this->createAdmin();

        $enquiry = Enquiry::create([
            'source' => 'contact',
            'full_name' => 'Meera Shah',
            'phone' => '9898989898',
            'message' => 'Interested in bedroom set.',
            'status' => 'new',
        ]);

        $response = $this->actingAs($admin)
            ->patchJson(route('admin.enquiries.markRead', $enquiry));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'is_read' => true,
                'status' => 'read',
            ]);

        $enquiry->refresh();
        $this->assertTrue($enquiry->is_read);
        $this->assertNotNull($enquiry->read_at);
        $this->assertSame('read', $enquiry->status);
    }

    public function test_admin_can_update_connect_reply_reminder_and_process_step(): void
    {
        $admin = $this->createAdmin();

        $enquiry = Enquiry::create([
            'source' => 'product',
            'full_name' => 'Kiran Joshi',
            'phone' => '9123456789',
            'product_name' => 'Boss Sofa',
            'message' => 'Send price list.',
            'status' => 'new',
        ]);

        $this->assertTrue($enquiry->needsReminder());

        $response = $this->actingAs($admin)->patch(route('admin.enquiries.update', $enquiry), [
            'status' => 'replied',
            'is_read' => '1',
            'is_connected' => '1',
            'is_replied' => '1',
            'reminder_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'admin_notes' => 'Called customer and sent catalogue on WhatsApp.',
        ]);

        $response->assertRedirect();

        $enquiry->refresh();
        $this->assertTrue($enquiry->is_read);
        $this->assertTrue($enquiry->is_connected);
        $this->assertTrue($enquiry->is_replied);
        $this->assertNotNull($enquiry->read_at);
        $this->assertNotNull($enquiry->connected_at);
        $this->assertNotNull($enquiry->replied_at);
        $this->assertSame('replied', $enquiry->status);
        $this->assertSame('Called customer and sent catalogue on WhatsApp.', $enquiry->admin_notes);
        $this->assertFalse($enquiry->needsReminder());
    }

    public function test_quick_process_step_dropdown_syncs_read_connected_and_replied_flags(): void
    {
        $admin = $this->createAdmin();

        $enquiry = Enquiry::create([
            'source' => 'popup',
            'full_name' => 'Amit Desai',
            'phone' => '9000011111',
            'message' => 'Dealer enquiry.',
            'status' => 'new',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.enquiries.status', $enquiry), ['status' => 'resolved'])
            ->assertRedirect();

        $enquiry->refresh();
        $this->assertSame('resolved', $enquiry->status);
        $this->assertTrue($enquiry->is_read);
        $this->assertTrue($enquiry->is_connected);
        $this->assertTrue($enquiry->is_replied);
        $this->assertFalse($enquiry->needsReminder());
    }

    public function test_dashboard_displays_enquiry_followup_reminders(): void
    {
        $admin = $this->createAdmin();

        Enquiry::create([
            'source' => 'page',
            'full_name' => 'Pending Customer',
            'phone' => '9876500001',
            'message' => 'Waiting for call back.',
            'status' => 'new',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Pending Reminders / Total Enquiries');
        $response->assertSee('Recent Enquiries');
        $response->assertSee('Pending Customer');
    }
}
