<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampusFixTest extends TestCase
{
    use RefreshDatabase;

    private function category(): Category
    {
        return Category::create(['name'=>'Jaringan','description'=>'Masalah Wi-Fi','is_active'=>true]);
    }

    private function reporter(): User { return User::factory()->create(['role'=>'reporter']); }
    private function technician(): User { return User::factory()->create(['role'=>'technician']); }
    private function admin(): User { return User::factory()->create(['role'=>'admin']); }
    private function fields(Category $category): array
    {
        return ['title'=>'Wi-Fi gedung A tidak menyala','category_id'=>$category->id,'location'=>'Gedung A lantai 2','description'=>'Tidak dapat terhubung ke jaringan sejak pagi.','priority'=>'high'];
    }
    private function ticket(User $reporter, Category $category): Ticket
    {
        return Ticket::create($this->fields($category)+['reporter_id'=>$reporter->id,'status'=>'open']);
    }

    public function test_landing_and_login_are_public(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_new_account_is_always_reporter(): void
    {
        $this->post('/register', [
            'name'=>'Pengguna Baru','email'=>'baru@example.test','password'=>'password123','password_confirmation'=>'password123',
            'role'=>'admin',
        ])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users',['email'=>'baru@example.test','role'=>'reporter']);
    }

    public function test_reporter_creates_and_edits_own_ticket(): void
    {
        $user=$this->reporter(); $cat=$this->category();
        $this->actingAs($user)->post(route('tickets.store'),$this->fields($cat))->assertRedirect();
        $ticket=Ticket::firstOrFail();
        $this->assertSame('open',$ticket->status);
        $this->assertDatabaseHas('ticket_updates',['ticket_id'=>$ticket->id,'event'=>'created']);
        $this->put(route('tickets.update',$ticket),array_replace($this->fields($cat),['title'=>'Wi-Fi gedung A masih bermasalah']))->assertRedirect();
        $this->assertSame('Wi-Fi gedung A masih bermasalah',$ticket->fresh()->title);
    }

    public function test_reporter_cannot_access_other_peoples_tickets_or_admin_pages(): void
    {
        $owner=$this->reporter(); $other=$this->reporter();$cat=$this->category();$ticket=$this->ticket($owner,$cat);
        $this->actingAs($other)->get(route('tickets.show',$ticket))->assertForbidden();
        $this->actingAs($other)->get(route('categories.index'))->assertForbidden();
        $this->actingAs($other)->post(route('tickets.assign',$ticket),['assigned_to'=>null])->assertForbidden();
    }

    public function test_technician_may_only_update_assigned_ticket(): void
    {
        $owner=$this->reporter();$admin=$this->admin();$tech=$this->technician();$other=$this->technician();$cat=$this->category();$ticket=$this->ticket($owner,$cat);
        $this->actingAs($admin)->post(route('tickets.assign',$ticket),['assigned_to'=>$tech->id])->assertRedirect();
        $ticket->refresh();
        $this->actingAs($other)->get(route('tickets.show',$ticket))->assertForbidden();
        $this->actingAs($tech)->post(route('tickets.status',$ticket),['status'=>'in_progress','note'=>'Pemeriksaan awal'])->assertRedirect();
        $ticket->refresh();$this->assertSame('in_progress',$ticket->status);
        $this->post(route('tickets.status',$ticket),['status'=>'resolved','note'=>'Restart access point berhasil'])->assertRedirect();
        $this->assertSame('resolved',$ticket->fresh()->status);
        $this->assertNotNull($ticket->fresh()->resolved_at);
    }

    public function test_technician_must_provide_resolution_note(): void
    {
        $owner=$this->reporter();$tech=$this->technician();$cat=$this->category();$ticket=$this->ticket($owner,$cat);
        $ticket->update(['status'=>'in_progress','assigned_to'=>$tech->id]);
        $this->actingAs($tech)->post(route('tickets.status',$ticket),['status'=>'resolved','note'=>''])->assertSessionHasErrors('note');
    }

    public function test_admin_can_close_resolved_ticket_and_soft_delete_it(): void
    {
        $owner=$this->reporter();$admin=$this->admin();$cat=$this->category();$ticket=$this->ticket($owner,$cat);
        $ticket->update(['status'=>'resolved','resolved_at'=>now()]);
        $this->actingAs($admin)->post(route('tickets.status',$ticket),['status'=>'closed'])->assertRedirect();
        $this->assertSame('closed',$ticket->fresh()->status);
        $this->delete(route('tickets.destroy',$ticket))->assertRedirect(route('tickets.index'));
        $this->assertSoftDeleted('tickets',['id'=>$ticket->id]);
    }

    public function test_used_category_is_deactivated_instead_of_deleted(): void
    {
        $owner=$this->reporter();$admin=$this->admin();$cat=$this->category();$this->ticket($owner,$cat);
        $this->actingAs($admin)->delete(route('categories.destroy',$cat))->assertRedirect();
        $this->assertDatabaseHas('categories',['id'=>$cat->id,'is_active'=>false]);
    }
}
