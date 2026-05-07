<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcurementTables extends Migration
{
    public function up()
    {
        // Single main table for all procurement operations
        Schema::create('procurement_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->integer('quantity_required');
            $table->string('unit')->default('piece'); // piece, kg, box, etc.
            $table->decimal('estimated_budget', 10, 2)->nullable();
            $table->date('deadline');
            $table->enum('status', ['draft', 'published', 'awarded', 'completed', 'cancelled'])->default('draft');
            $table->boolean('is_purchased')->default(false);
            $table->timestamp('purchased_at')->nullable();
            $table->text('purchase_notes')->nullable();
            
            // Admin fields
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
        
        // Proposals table (connected to procurement_items)
        Schema::create('procurement_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('procurement_item_id')->constrained('procurement_items')->onDelete('cascade');
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('phone');
            $table->string('product_name');
            $table->text('product_description');
            $table->integer('quantity_offered');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->string('delivery_time'); // e.g., "5 days", "2 weeks"
            $table->text('specifications')->nullable();
            $table->string('warranty_period')->nullable();
            $table->json('additional_documents')->nullable(); // Store file paths
            $table->string('proposal_file')->nullable();
            $table->text('terms_conditions')->nullable();
            
            // Status tracking
            $table->enum('status', ['pending', 'under_review', 'accepted', 'rejected', 'awarded'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            
            $table->timestamps();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('procurement_proposals');
        Schema::dropIfExists('procurement_items');
    }
}