<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PaymentSetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin user
        User::updateOrCreate(
            ['phone' => '01000000000'],
            [
                'name'      => 'Admin',
                'phone'     => '01000000000',
                'email'     => 'admin@honeynutsell.com',
                'password'  => Hash::make('admin123'),
                'is_admin'  => true,
                'address'   => 'Dhaka, Bangladesh',
                'city'      => 'Dhaka',
                'district'  => 'Dhaka',
            ]
        );

        // 2. Sample customer
        User::updateOrCreate(
            ['phone' => '01700000000'],
            [
                'name'      => 'Demo Customer',
                'phone'     => '01700000000',
                'email'     => 'customer@example.com',
                'password'  => Hash::make('customer123'),
                'address'   => '123 Demo Street',
                'city'      => 'Dhaka',
                'district'  => 'Dhaka',
            ]
        );

        // 3. Categories
        $categories = [
            ['name_en' => 'Sundarban Honey',     'name_bn' => 'সুন্দরবন মধু',     'description_en' => 'Wild honey from Sundarban mangrove forests.',   'description_bn' => 'সুন্দরবন থেকে সংগৃহীত বন্য মধু।'],
            ['name_en' => 'Mustard Honey',       'name_bn' => 'সরিষা মধু',         'description_en' => 'Light honey from mustard flower fields.',         'description_bn' => 'সরিষা ফুলের মাঠ থেকে হালকা মধু।'],
            ['name_en' => 'Litchi Honey',        'name_bn' => 'লিচু মধু',          'description_en' => 'Sweet honey collected from litchi orchards.',    'description_bn' => 'লিচু বাগান থেকে সংগৃহীত মিষ্টি মধু।'],
            ['name_en' => 'Black Seed Honey',    'name_bn' => 'কালিজিরা মধু',     'description_en' => 'Honey infused with black seed benefits.',         'description_bn' => 'কালিজিরার গুণসম্পন্ন মধু।'],
            ['name_en' => 'Mixed Flower Honey',  'name_bn' => 'মিক্সড ফ্লাওয়ার মধু','description_en' => 'Natural honey from mixed wildflowers.',           'description_bn' => 'বন্য মিশ্র ফুল থেকে প্রাকৃতিক মধু।'],
        ];

        $catRecords = [];
        foreach ($categories as $data) {
            $cat = Category::updateOrCreate(
                ['name_en' => $data['name_en']],
                array_merge($data, ['is_active' => true, 'sort_order' => count($catRecords)])
            );
            $catRecords[] = $cat;
        }

        // 4. Products — with beautiful honey images from Unsplash
        $products = [
            ['cat_index' => 0, 'name_en' => 'Sundarban Khalisha Honey 500g', 'name_bn' => 'সুন্দরবন খালিশা মধু ৫০০গ্রাম', 'price' => 650, 'discount' => 550, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=400&h=400&fit=crop', 'desc_en' => 'Pure wild honey collected from the deep Sundarban mangrove forests. Rich, bold flavor.', 'desc_bn' => 'সুন্দরবনের গভীর থেকে সংগৃহীত ১০০% খাঁটি বন্য মধু। সমৃদ্ধ স্বাদ।'],
            ['cat_index' => 0, 'name_en' => 'Sundarban Khalisha Honey 1kg',   'name_bn' => 'সুন্দরবন খালিশা মধু ১কেজি',   'price' => 1200,'discount' => null,'weight' => 1000,'unit_en' => '1kg',  'unit_bn' => '১ কেজি',  'image' => 'https://images.unsplash.com/photo-1573812461383-e5f8b75d6fbb?w=400&h=400&fit=crop', 'desc_en' => 'Larger pack of Sundarban Khalisha honey — best value.',                                'desc_bn' => 'সুন্দরবন খালিশা মধুর বড় প্যাক — সেরা মূল্য।'],
            ['cat_index' => 1, 'name_en' => 'Mustard Flower Honey 500g',      'name_bn' => 'সরিষা ফুলের মধু ৫০০গ্রাম',   'price' => 480, 'discount' => 420, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1471943311424-646960669fbc?w=400&h=400&fit=crop', 'desc_en' => 'Light, golden honey from mustard flower fields of northern Bangladesh.',          'desc_bn' => 'উত্তর বাংলার সরিষা ক্ষেত থেকে হালকা সোনালী মধু।'],
            ['cat_index' => 2, 'name_en' => 'Litchi Honey 500g',              'name_bn' => 'লিচু মধু ৫০০গ্রাম',         'price' => 580, 'discount' => 520, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1558642891-93614557805d?w=400&h=400&fit=crop', 'desc_en' => 'Sweet aromatic honey collected from litchi orchards in Dinajpur.',                 'desc_bn' => 'দিনাজপুরের লিচু বাগান থেকে মিষ্টি সুগন্ধি মধু।'],
            ['cat_index' => 3, 'name_en' => 'Black Seed Honey 500g',          'name_bn' => 'কালিজিরা মধু ৫০০গ্রাম',     'price' => 720, 'discount' => null,'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1615937695205-5b5b87d4d57b?w=400&h=400&fit=crop', 'desc_en' => 'Honey with black seed infusion — traditional health benefits.',                     'desc_bn' => 'কালিজিরা মিশ্রিত মধু — ঐতিহ্যবাহী স্বাস্থ্য গুণ।'],
            ['cat_index' => 4, 'name_en' => 'Mixed Flower Honey 1kg',         'name_bn' => 'মিক্সড ফ্লাওয়ার মধু ১কেজি','price' => 980, 'discount' => 880, 'weight' => 1000,'unit_en' => '1kg',  'unit_bn' => '১ কেজি',  'image' => 'https://images.unsplash.com/photo-1582121681977-4070d4e4a1e5?w=400&h=400&fit=crop', 'desc_en' => 'Natural honey from mixed wildflowers across Bangladesh.',                            'desc_bn' => 'বাংলাদেশের বিভিন্ন বন্য ফুল থেকে প্রাকৃতিক মধু।'],
            ['cat_index' => 4, 'name_en' => 'Mixed Flower Honey 500g',        'name_bn' => 'মিক্সড ফ্লাওয়ার মধু ৫০০গ্রাম','price'=>520,'discount' => 460, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1559339352-4d10895366b3?w=400&h=400&fit=crop', 'desc_en' => 'Half-kg pack of mixed flower honey.',                                                 'desc_bn' => 'মিক্সড ফ্লাওয়ার মধুর অর্ধেক প্যাক।'],
            ['cat_index' => 0, 'name_en' => 'Premium Sundarban Honey 1kg',    'name_bn' => 'প্রিমিয়াম সুন্দরবন মধু ১কেজি','price'=>1450,'discount'=>1300,'weight' => 1000,'unit_en' => '1kg',  'unit_bn' => '১ কেজি',  'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=400&h=400&fit=crop', 'desc_en' => 'Premium grade Sundarban honey — lab-tested and certified.',                          'desc_bn' => 'প্রিমিয়াম সুন্দরবন মধু — ল্যাব টেস্টেড ও সার্টিফায়েড।'],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['name_en' => $p['name_en']],
                [
                    'category_id'           => $catRecords[$p['cat_index']]->id,
                    'name_bn'               => $p['name_bn'],
                    'short_description_en'  => substr($p['desc_en'], 0, 80),
                    'short_description_bn'  => substr($p['desc_bn'], 0, 80),
                    'description_en'        => $p['desc_en'],
                    'description_bn'        => $p['desc_bn'],
                    'price'                 => $p['price'],
                    'discount_price'        => $p['discount'],
                    'unit_en'               => $p['unit_en'],
                    'unit_bn'               => $p['unit_bn'],
                    'weight_grams'          => $p['weight'],
                    'image'                 => $p['image'],
                    'stock'                 => 50,
                    'is_featured'           => in_array($p['name_en'], ['Sundarban Khalisha Honey 500g','Litchi Honey 500g','Black Seed Honey 500g']),
                    'is_active'             => true,
                ]
            );
        }

        // 5. Payment settings — bKash / Nagad / Rocket numbers + procedures (admin-editable)
        $paymentSettings = [
            // bKash
            ['key'=>'bkash',            'label_en'=>'bKash',          'label_bn'=>'বিকাশ',          'group'=>'payment', 'sort_order'=>0, 'value'=>'', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'bkash_number',     'label_en'=>'bKash Number',   'label_bn'=>'বিকাশ নম্বর',    'group'=>'payment', 'sort_order'=>1, 'value'=>'01700-000000', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'bkash_account_type','label_en'=>'Account Type',  'label_bn'=>'অ্যাকাউন্ট টাইপ','group'=>'payment', 'sort_order'=>2, 'value'=>'Personal', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'bkash_procedure',  'label_en'=>'Payment Procedure','label_bn'=>'পেমেন্ট প্রসিডিউর','group'=>'payment','sort_order'=>3,'value'=>'',
                'instructions_en'=>"1. Open bKash App or Dial *247#\n2. Send Money to: 01700-000000\n3. Enter the exact order amount\n4. Keep the Transaction ID (TrxID)\n5. Enter TrxID in the form and submit",
                'instructions_bn'=>"১. বিকাশ অ্যাপ খুলুন বা *247# ডায়াল করুন\n২. সেন্ড মানি করুন: 01700-000000\n৩. অর্ডারের ঠিক পরিমাণ লিখুন\n৪. ট্রানজেকশন আইডি (TrxID) সংরক্ষণ করুন\n৫. TrxID ফর্মে লিখে সাবমিট করুন"],

            // Nagad
            ['key'=>'nagad',            'label_en'=>'Nagad',           'label_bn'=>'নগদ',            'group'=>'payment', 'sort_order'=>4, 'value'=>'', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'nagad_number',     'label_en'=>'Nagad Number',    'label_bn'=>'নগদ নম্বর',      'group'=>'payment', 'sort_order'=>5, 'value'=>'01800-000000', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'nagad_account_type','label_en'=>'Account Type',   'label_bn'=>'অ্যাকাউন্ট টাইপ','group'=>'payment', 'sort_order'=>6, 'value'=>'Personal', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'nagad_procedure',  'label_en'=>'Payment Procedure','label_bn'=>'পেমেন্ট প্রসিডিউর','group'=>'payment','sort_order'=>7,'value'=>'',
                'instructions_en'=>"1. Open Nagad App or Dial *167#\n2. Send Money to: 01800-000000\n3. Enter the exact order amount\n4. Keep the Transaction ID\n5. Enter TrxID in the form and submit",
                'instructions_bn'=>"১. নগদ অ্যাপ খুলুন বা *167# ডায়াল করুন\n২. সেন্ড মানি করুন: 01800-000000\n৩. অর্ডারের ঠিক পরিমাণ লিখুন\n৪. ট্রানজেকশন আইডি সংরক্ষণ করুন\n৫. TrxID ফর্মে লিখে সাবমিট করুন"],

            // Rocket
            ['key'=>'rocket',           'label_en'=>'Rocket',          'label_bn'=>'রকেট',           'group'=>'payment', 'sort_order'=>8,  'value'=>'', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'rocket_number',    'label_en'=>'Rocket Number',   'label_bn'=>'রকেট নম্বর',     'group'=>'payment', 'sort_order'=>9,  'value'=>'01900-000000-1', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'rocket_account_type','label_en'=>'Account Type',  'label_bn'=>'অ্যাকাউন্ট টাইপ','group'=>'payment', 'sort_order'=>10, 'value'=>'Personal', 'instructions_en'=>'', 'instructions_bn'=>''],
            ['key'=>'rocket_procedure', 'label_en'=>'Payment Procedure','label_bn'=>'পেমেন্ট প্রসিডিউর','group'=>'payment','sort_order'=>11,'value'=>'',
                'instructions_en'=>"1. Open Rocket App or Dial *322#\n2. Send Money to: 01900-000000-1\n3. Enter the exact order amount\n4. Keep the Transaction ID\n5. Enter TrxID in the form and submit",
                'instructions_bn'=>"১. রকেট অ্যাপ খুলুন বা *322# ডায়াল করুন\n২. সেন্ড মানি করুন: 01900-000000-1\n৩. অর্ডারের ঠিক পরিমাণ লিখুন\n৪. ট্রানজেকশন আইডি সংরক্ষণ করুন\n৫. TrxID ফর্মে লিখে সাবমিট করুন"],

            // Policy
            ['key'=>'return_policy',    'label_en'=>'Return Policy',   'label_bn'=>'রিটার্ন পলিসি',  'group'=>'policy',  'sort_order'=>0, 'value'=>'', 'instructions_en'=>'Products are non-refundable once delivered unless damaged.', 'instructions_bn'=>'ডেলিভারির পর প্রোডাক্ট রিফান্ডযোগ্য নয়, তবে ক্ষতিগ্রস্ত হলে রিফান্ড পাবেন।'],
            ['key'=>'warranty_policy',  'label_en'=>'Warranty Policy', 'label_bn'=>'ওয়ারেন্টি পলিসি','group'=>'policy',  'sort_order'=>1, 'value'=>'', 'instructions_en'=>'Please keep this invoice for future reference and warranty claims.', 'instructions_bn'=>'ভবিষ্যতে রেফারেন্স ও ওয়ারেন্টির জন্য এই ইনভয়েস সংরক্ষণ করুন।'],
            ['key'=>'delivery_policy',  'label_en'=>'Delivery Policy', 'label_bn'=>'ডেলিভারি পলিসি',  'group'=>'policy',  'sort_order'=>2, 'value'=>'', 'instructions_en'=>'Delivery usually takes 2-4 business days inside Bangladesh.', 'instructions_bn'=>'সাধারণত ২-৪ কর্মদিবসে ডেলিভারি হয়।'],
            ['key'=>'complaint_policy', 'label_en'=>'Complaint Policy','label_bn'=>'অভিযোগ নীতি',   'group'=>'policy',  'sort_order'=>3, 'value'=>'', 'instructions_en'=>'For any complaint, contact us within 24 hours of delivery.', 'instructions_bn'=>'অভিযোগের জন্য ডেলিভারির ২৪ ঘণ্টার মধ্যে যোগাযোগ করুন।'],

            // SMS Auto-Verify
            ['key'=>'sms_webhook_token',  'label_en'=>'SMS Webhook Token',  'label_bn'=>'SMS Webhook টোকেন',  'group'=>'security', 'sort_order'=>0, 'value'=>'', 'instructions_en'=>'Auto-generated by: php artisan sms:generate-token.', 'instructions_bn'=>'php artisan sms:generate-token দ্বারা স্বয়ংক্রিয়ভাবে তৈরি।'],
            ['key'=>'sms_auto_verify_enabled', 'label_en'=>'SMS Auto-Verify Status', 'label_bn'=>'SMS অটো-ভেরিফাই স্ট্যাটাস', 'group'=>'security', 'sort_order'=>1, 'value'=>'off', 'instructions_en'=>'Set to "on" when admin has configured SMS forwarder app.', 'instructions_bn'=>'Admin SMS forwarder অ্যাপ সেট আপ করার পর "on" করুন।'],
        ];

        foreach ($paymentSettings as $ps) {
            PaymentSetting::updateOrCreate(['key' => $ps['key']], array_merge($ps, ['is_active' => true]));
        }
    }
}
