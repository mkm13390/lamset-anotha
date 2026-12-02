<?php
namespace Tests\Feature;

use App\Services\ShoppingAssistant;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ShoppingAssistantTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        config(['database.default'=>'assistant_test','database.connections.assistant_test'=>[
            'driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>false,
        ], 'shopping_assistant.api_key'=>'test-only-not-a-secret',
            'storefront.storefront.assistant_enabled'=>true]);
        DB::purge('assistant_test');
        Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name_ar');$t->string('name_en')->nullable();$t->boolean('is_active')->default(true);});
        Schema::create('products',function(Blueprint $t){$t->id();$t->integer('category_id');$t->string('name_ar');$t->string('name_en')->nullable();$t->text('description_ar')->nullable();$t->text('description_en')->nullable();$t->decimal('price',10,3);$t->boolean('is_active')->default(true);});
        Schema::create('product_variants',function(Blueprint $t){$t->id();$t->integer('product_id');$t->decimal('price',10,3)->nullable();$t->string('color_name_ar')->nullable();$t->string('color_name_en')->nullable();$t->string('size')->nullable();$t->integer('stock_quantity')->default(0);$t->boolean('is_active')->default(true);});
        Schema::create('product_images',function(Blueprint $t){$t->id();$t->integer('product_id');$t->string('image');$t->boolean('is_primary')->default(false);});
        DB::table('categories')->insert(['id'=>1,'name_ar'=>'حقائب','is_active'=>true]);
        DB::table('products')->insert([
            ['id'=>1,'category_id'=>1,'name_ar'=>'حقيبة سوداء','price'=>5,'is_active'=>true],
            ['id'=>2,'category_id'=>1,'name_ar'=>'حقيبة بديلة','price'=>12,'is_active'=>true],
            ['id'=>3,'category_id'=>1,'name_ar'=>'منتج مخفي','price'=>2,'is_active'=>false],
        ]);
        DB::table('product_variants')->insert([
            ['product_id'=>1,'price'=>5,'color_name_ar'=>'أسود','stock_quantity'=>0,'is_active'=>true],
            ['product_id'=>1,'price'=>20,'color_name_ar'=>'أسود','stock_quantity'=>3,'is_active'=>true],
            ['product_id'=>2,'price'=>12,'color_name_ar'=>'أسود','stock_quantity'=>1,'is_active'=>true],
            ['product_id'=>3,'price'=>2,'color_name_ar'=>'أسود','stock_quantity'=>9,'is_active'=>true],
        ]);
    }

    private function requestPlan(array $changes=[]): array
    {
        return array_replace(['intent'=>'search','query'=>'','category_id'=>1,'max_price'=>15,'currency'=>'OMR','color'=>null,'size'=>null],$changes);
    }

    public function test_budget_uses_available_variant_not_cheapest_sold_out_variant(): void
    {
        $result=app(ShoppingAssistant::class)->answer($this->requestPlan());
        $this->assertSame([2],array_column($result['products'],'id'));
        $this->assertSame(12.0,$result['products'][0]['price_from']);
    }

    public function test_alternatives_preserve_budget_and_category(): void
    {
        $result=app(ShoppingAssistant::class)->answer($this->requestPlan(['query'=>'حقيبة سوداء']));
        $this->assertSame([2],array_column($result['products'],'id'));
    }

    public function test_comparison_never_discloses_inactive_products(): void
    {
        $result=app(ShoppingAssistant::class)->compare([1,3]);
        $this->assertSame([1],array_column($result['products'],'id'));
        $this->assertSame(20.0,$result['products'][0]['price_from']);
    }

    public function test_provider_plan_is_validated_and_unknown_category_is_discarded(): void
    {
        Http::fake(['api.openai.com/*'=>Http::response(['status'=>'completed','output'=>[
            ['type'=>'message','content'=>[['type'=>'output_text','text'=>json_encode($this->requestPlan(['category_id'=>999]))]]],
        ]])]);
        $plan=app(ShoppingAssistant::class)->plan('أريد حقيبة',[]);
        $this->assertNull($plan['category_id']);
        Http::assertSent(fn($request)=>$request['store']===false && $request['text']['format']['strict']===true);
    }

    public function test_non_omr_budget_is_not_silently_converted(): void
    {
        $result=app(ShoppingAssistant::class)->answer($this->requestPlan(['currency'=>'other']));
        $this->assertSame([],$result['products']);
        $this->assertStringContainsString('العُماني',$result['message']);
    }

    public function test_switch_or_missing_key_disables_assistant(): void
    {
        config(['storefront.storefront.assistant_enabled'=>false]);
        $this->assertFalse(app(ShoppingAssistant::class)->enabled());
        config(['storefront.storefront.assistant_enabled'=>true,'shopping_assistant.api_key'=>'']);
        $this->assertFalse(app(ShoppingAssistant::class)->enabled());
    }
}
