<?php

namespace Tests\Feature;

use App\Enums\ImageValidationStatus;
use App\Enums\MembershipStatus;
use App\Enums\ReportType;
use App\Models\Barangay;
use App\Models\Category;
use App\Models\ItemImage;
use App\Models\ItemReport;
use App\Models\Organization;
use App\Models\OrganizationMembership;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDataTableTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_reports_datatable_returns_server_side_json_with_actions_in_first_column(): void
    {
        $org = Organization::query()->firstOrFail();
        $admin = User::factory()->create();
        $role = Role::query()->where('key', 'institution_admin')->firstOrFail();
        OrganizationMembership::query()->create([
            'user_id' => $admin->id,
            'organization_id' => $org->id,
            'role_id' => $role->id,
            'status' => MembershipStatus::Active,
        ]);

        $category = Category::query()->firstOrFail();
        $barangay = Barangay::query()->firstOrFail();

        $report = ItemReport::factory()->create([
            'type' => ReportType::Found,
            'item_name' => 'DataTable Test Camera',
            'category_id' => $category->id,
            'barangay_id' => $barangay->id,
            'handling_organization_id' => $org->id,
            'custody_organization_id' => $org->id,
        ]);

        $image = ItemImage::query()->create([
            'item_report_id' => $report->id,
            'private_path' => 'item-images/private/'.$report->id.'/camera.jpg',
            'mime' => 'image/jpeg',
            'size' => 1234,
            'sha256' => str_repeat('a', 64),
            'validation_status' => ImageValidationStatus::Passed,
            'is_primary' => true,
        ]);

        $response = $this->actingAs($admin)
            ->getJson(route('admin.datatables.reports', [
                'draw' => 3,
                'start' => 0,
                'length' => 10,
                'search' => ['value' => 'DataTable Test Camera'],
            ]))
            ->assertOk()
            ->assertJsonPath('draw', 3)
            ->assertJsonPath('recordsFiltered', 1);

        $firstRow = $response->json('data.0');
        $this->assertStringContainsString('Review', (string) $firstRow[0]);
        $this->assertStringContainsString('DataTable Test Camera', (string) $firstRow[1]);
        $this->assertStringContainsString(route('admin.images.preview', $image), (string) $firstRow[1]);
        $this->assertStringContainsString($report->reference_no, (string) $firstRow[6]);
    }

    public function test_admin_datatables_filter_by_date_range_and_parent_category(): void
    {
        $org = Organization::query()->firstOrFail();
        $admin = User::factory()->create();
        $role = Role::query()->where('key', 'platform_super_admin')->firstOrFail();
        OrganizationMembership::query()->create([
            'user_id' => $admin->id,
            'organization_id' => $org->id,
            'role_id' => $role->id,
            'status' => MembershipStatus::Active,
        ]);

        $electronics = Category::query()->where('slug', 'electronics')->firstOrFail();
        $phones = Category::query()->where('slug', 'mobile-phones')->firstOrFail();
        $eyewear = Category::query()->where('slug', 'eyewear')->firstOrFail();
        $barangay = Barangay::query()->firstOrFail();

        $matchingPhone = ItemReport::factory()->create([
            'type' => ReportType::Found,
            'item_name' => 'Filtered Nov Phone',
            'category_id' => $phones->id,
            'barangay_id' => $barangay->id,
            'handling_organization_id' => $org->id,
            'custody_organization_id' => $org->id,
            'occurred_date' => '2026-11-15',
        ]);

        ItemReport::factory()->create([
            'type' => ReportType::Found,
            'item_name' => 'Out of Date Phone',
            'category_id' => $phones->id,
            'barangay_id' => $barangay->id,
            'handling_organization_id' => $org->id,
            'custody_organization_id' => $org->id,
            'occurred_date' => '2026-10-01',
        ]);

        ItemReport::factory()->create([
            'type' => ReportType::Found,
            'item_name' => 'Wrong Category Shades',
            'category_id' => $eyewear->id,
            'barangay_id' => $barangay->id,
            'handling_organization_id' => $org->id,
            'custody_organization_id' => $org->id,
            'occurred_date' => '2026-11-16',
        ]);

        // Selecting parent category 'electronics' matches child category 'mobile-phones' inside date range
        $response = $this->actingAs($admin)
            ->getJson(route('admin.datatables.reports', [
                'draw' => 1,
                'start' => 0,
                'length' => 15,
                'category_id' => $electronics->id,
                'date_from' => '2026-11-10',
                'date_to' => '2026-11-20',
            ]))
            ->assertOk()
            ->assertJsonPath('recordsFiltered', 1);

        $this->assertStringContainsString($matchingPhone->reference_no, (string) $response->json('data.0.6'));

        // Page index also renders with active filters without error
        $this->actingAs($admin)
            ->get(route('admin.claims.index', [
                'category_id' => $electronics->id,
                'date_from' => '2026-11-10',
                'date_to' => '2026-11-20',
            ]))
            ->assertOk();
    }
}
