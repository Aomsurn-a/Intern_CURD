<?php

namespace Tests\Feature;

use App\Http\Requests\BulkDeleteProductsRequest;
use App\Models\Product;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class BulkDeleteProductsRequestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->text('sub_description')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function test_product_ids_are_validated_in_one_query(): void
    {
        $products = Product::factory()->count(3)->create();
        $queries = [];

        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            if (str_contains($query->sql, 'products') && str_starts_with(strtolower($query->sql), 'select')) {
                $queries[] = $query->sql;
            }
        });

        $validator = Validator::make(
            ['products' => $products->modelKeys()],
            (new BulkDeleteProductsRequest)->rules(),
        );

        $this->assertTrue($validator->passes());
        $this->assertCount(1, $queries);
        $this->assertStringContainsString(' in ', strtolower($queries[0]));
    }

    public function test_bulk_validation_rejects_nonexistent_product_ids(): void
    {
        $product = Product::factory()->create();
        $queries = [];

        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            if (str_contains($query->sql, 'products') && str_starts_with(strtolower($query->sql), 'select')) {
                $queries[] = $query->sql;
            }
        });

        $validator = Validator::make(
            ['products' => [$product->getKey(), 999999]],
            (new BulkDeleteProductsRequest)->rules(),
        );

        $this->assertFalse($validator->passes());
        $this->assertCount(1, $queries);
        $this->assertTrue($validator->errors()->has('products'));
    }
}
