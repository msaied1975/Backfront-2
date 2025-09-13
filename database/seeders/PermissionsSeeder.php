<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use App\Models\PermissionTranslation;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $this->seed($this->permissions());
    }

    public function seed(array $permissions = []): void
    {
        $permissions_array = [];

        foreach ($permissions as $permission) {
            $model = Permission::firstOrCreate(['name' => $permission['name']]);

            $model->translations()->delete();

            foreach ($permission['translations'] as $translation) {
                PermissionTranslation::create([
                    'display_name' => $translation['display_name'],
                    'locale' => $translation['locale'],
                    'permission_id' => $model->id,
                ]);
            }

            $role = Role::create(['name' => $permission['name']]);

            $role->translateOrNew('ar')->display_name =  $permission['display_name_ar'];
            $role->translateOrNew('en')->display_name =  $permission['display_name_en'];

            $role->permissions()->attach([$model->id]);

            $role->save();

            $permissions_array[] = $model->id;
        }

        $role = Role::create(['name' => 'super_admin']);

        $role->translateOrNew('ar')->display_name =  'المشرف الأعلى';
        $role->translateOrNew('en')->display_name =  'Super admin';

        $role->permissions()->attach($permissions_array);

        $role->save();
    }

    private function permissions(): array
    {
        return [
            [
                'name' => 'admin',
                'display_name_ar' => 'الإدارة',
                'display_name_en' => 'admin',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'الإدارة'],
                    ['locale' => 'en', 'display_name' => 'Admin'],
                ],
            ],
            [
                'name' => 'contact_us',
                'display_name_ar' => 'إتصل بنا',
                'display_name_en' => 'contact_us',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'إتصل بنا'],
                    ['locale' => 'en', 'display_name' => 'Contact us'],
                ],
            ],
            [
                'name' => 'setting',
                'display_name_ar' => 'الإعدادات',
                'display_name_en' => 'setting',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'الإعدادات'],
                    ['locale' => 'en', 'display_name' => 'Setting'],
                ],
            ],
            [
                'name' => 'role',
                'display_name_ar' => 'القواعد',
                'display_name_en' => 'role',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'القواعد'],
                    ['locale' => 'en', 'display_name' => 'Role'],
                ],
            ],
            [
                'name' => 'seo',
                'display_name_ar' => 'البحث',
                'display_name_en' => 'SEO',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'البحث'],
                    ['locale' => 'en', 'display_name' => 'SEO'],
                ],
            ],
            [
                'name' => 'service',
                'display_name_ar' => 'الخدمات',
                'display_name_en' => 'service',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'الخدمات'],
                    ['locale' => 'en', 'display_name' => 'Service'],
                ],
            ],
            [
                'name' => 'product',
                'display_name_ar' => 'المنتجات',
                'display_name_en' => 'product',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'المنتجات'],
                    ['locale' => 'en', 'display_name' => 'Product'],
                ],
            ],
            [
                'name' => 'review',
                'display_name_ar' => 'التقييمات',
                'display_name_en' => 'review',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'التقييمات'],
                    ['locale' => 'en', 'display_name' => 'Review'],
                ],
            ],
            [
                'name' => 'about_us',
                'display_name_ar' => 'عنا',
                'display_name_en' => 'about_us',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'عنا'],
                    ['locale' => 'en', 'display_name' => 'About us'],
                ]
            ],
            [
                'name' => 'hero',
                'display_name_ar' => 'هيرو',
                'display_name_en' => 'hero',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'هيرو'],
                    ['locale' => 'en', 'display_name' => 'Hero'],
                ]
            ],
            [
                'name' => 'banner',
                'display_name_ar' => 'البانر',
                'display_name_en' => 'banner',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'البانر'],
                    ['locale' => 'en', 'display_name' => 'Banner'],
                ]
            ],
            [
                'name' => 'partner',
                'display_name_ar' => 'الشركاء',
                'display_name_en' => 'partner',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'الشركاء'],
                    ['locale' => 'en', 'display_name' => 'Partner'],
                ]
            ],
            [
                'name' => 'brand',
                'display_name_ar' => 'العلامات التجارية',
                'display_name_en' => 'brand',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'العلامات التجارية'],
                    ['locale' => 'en', 'display_name' => 'Brand'],
                ]
            ],
            [
                'name' => 'category',
                'display_name_ar' => 'الأقسام',
                'display_name_en' => 'category',
                'translations' => [
                    ['locale' => 'ar', 'display_name' => 'الأقسام'],
                    ['locale' => 'en', 'display_name' => 'Category'],
                ]
            ]
        ];
    }
}
