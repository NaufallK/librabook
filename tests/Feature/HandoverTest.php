<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_officer_can_handover_approved_loan_and_decrement_stock_by_quantity(): void
    {
        $officer = $this->createUserWithRole('petugas');
        $member = $this->createUserWithRole('anggota');
        $book = Book::factory()->create([
            'stock_total'     => 5,
            'stock_available' => 5,
        ]);

        $loan = Loan::create([
            'user_id' => $member->id,
            'status'  => 'disetujui',
        ]);
        $loan->details()->create([
            'book_id'  => $book->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($officer)->post(route('handovers.store', $loan), [
            'notes' => 'Kondisi buku baik',
        ]);

        $response->assertRedirect(route('handovers.index'));
        $this->assertDatabaseHas('books', [
            'id'              => $book->id,
            'stock_available' => 3,
        ]);
        $this->assertDatabaseHas('loans', [
            'id'     => $loan->id,
            'status' => 'dipinjam',
        ]);
        $this->assertDatabaseHas('handovers', [
            'loan_id'    => $loan->id,
            'officer_id' => $officer->id,
            'notes'      => 'Kondisi buku baik',
        ]);
    }

    public function test_handover_fails_if_loan_status_is_not_approved(): void
    {
        $officer = $this->createUserWithRole('petugas');
        $member = $this->createUserWithRole('anggota');
        $book = Book::factory()->create([
            'stock_total'     => 5,
            'stock_available' => 5,
        ]);

        $loan = Loan::create([
            'user_id' => $member->id,
            'status'  => 'pending',
        ]);
        $loan->details()->create([
            'book_id'  => $book->id,
            'quantity' => 1,
        ]);

        $response = $this->actingAs($officer)->post(route('handovers.store', $loan));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('books', [
            'id'              => $book->id,
            'stock_available' => 5,
        ]);
        $this->assertDatabaseCount('handovers', 0);
    }

    public function test_handover_fails_if_available_stock_is_insufficient(): void
    {
        $officer = $this->createUserWithRole('petugas');
        $member = $this->createUserWithRole('anggota');
        $book = Book::factory()->create([
            'stock_total'     => 5,
            'stock_available' => 1,
        ]);

        $loan = Loan::create([
            'user_id' => $member->id,
            'status'  => 'disetujui',
        ]);
        $loan->details()->create([
            'book_id'  => $book->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($officer)->post(route('handovers.store', $loan));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('loans', [
            'id'     => $loan->id,
            'status' => 'disetujui',
        ]);
        $this->assertDatabaseCount('handovers', 0);
    }
}
