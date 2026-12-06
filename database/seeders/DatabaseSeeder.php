<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\PaymentSetting;
use App\Models\Product;
use App\Models\SiteSetting;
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
            ['name' => 'Admin', 'phone' => '01000000000', 'email' => 'admin@honeynutsell.com', 'password' => Hash::make('admin123'), 'is_admin' => true, 'address' => 'Dhaka, Bangladesh', 'city' => 'Dhaka', 'district' => 'Dhaka']
        );

        // 2. Sample customer
        User::updateOrCreate(
            ['phone' => '01700000000'],
            ['name' => 'Demo Customer', 'phone' => '01700000000', 'email' => 'customer@example.com', 'password' => Hash::make('customer123'), 'address' => '123 Demo Street', 'city' => 'Dhaka', 'district' => 'Dhaka']
        );

        // 3. Categories
        $categories = [
            ['name_en' => 'Sundarban Honey', 'name_bn' => 'সুন্দরবন মধু', 'description_en' => 'Wild honey from Sundarban.', 'description_bn' => 'সুন্দরবন থেকে সংগৃহীত বন্য মধু।'],
            ['name_en' => 'Mustard Honey', 'name_bn' => 'সরিষা মধু', 'description_en' => 'Light honey from mustard fields.', 'description_bn' => 'সরিষা ফুলের মাঠ থেকে হালকা মধু।'],
            ['name_en' => 'Litchi Honey', 'name_bn' => 'লিচু মধু', 'description_en' => 'Sweet honey from litchi orchards.', 'description_bn' => 'লিচু বাগান থেকে মিষ্টি মধু।'],
            ['name_en' => 'Black Seed Honey', 'name_bn' => 'কালিজিরা মধু', 'description_en' => 'Honey with black seed benefits.', 'description_bn' => 'কালিজিরার গুণসম্পন্ন মধু।'],
            ['name_en' => 'Mixed Flower Honey', 'name_bn' => 'মিক্সড ফ্লাওয়ার মধু', 'description_en' => 'Natural honey from mixed wildflowers.', 'description_bn' => 'বন্য মিশ্র ফুল থেকে প্রাকৃতিক মধু।'],
        ];
        $catRecords = [];
        foreach ($categories as $data) {
            $cat = Category::updateOrCreate(['name_en' => $data['name_en']], array_merge($data, ['is_active' => true, 'sort_order' => count($catRecords)]));
            $catRecords[] = $cat;
        }

        // 4. Products — with images + badges (featured/favorite/new/upcoming)
        $products = [
            ['cat' => 0, 'name_en' => 'Sundarban Khalisha Honey 500g', 'name_bn' => 'সুন্দরবন খালিশা মধু ৫০০গ্রাম', 'price' => 650, 'discount' => 550, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=400&h=400&fit=crop', 'desc_en' => 'Pure wild honey from deep Sundarban.', 'desc_bn' => 'সুন্দরবনের গভীর থেকে ১০০% খাঁটি বন্য মধু।', 'featured' => true, 'favorite' => true, 'new' => false, 'upcoming' => false],
            ['cat' => 0, 'name_en' => 'Sundarban Khalisha Honey 1kg', 'name_bn' => 'সুন্দরবন খালিশা মধু ১কেজি', 'price' => 1200, 'discount' => null, 'weight' => 1000, 'unit_en' => '1kg', 'unit_bn' => '১ কেজি', 'image' => 'https://images.unsplash.com/photo-1573812461383-e5f8b75d6fbb?w=400&h=400&fit=crop', 'desc_en' => 'Larger pack — best value.', 'desc_bn' => 'বড় প্যাক — সেরা মূল্য।', 'featured' => true, 'favorite' => false, 'new' => false, 'upcoming' => false],
            ['cat' => 1, 'name_en' => 'Mustard Flower Honey 500g', 'name_bn' => 'সরিষা ফুলের মধু ৫০০গ্রাম', 'price' => 480, 'discount' => 420, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1471943311424-646960669fbc?w=400&h=400&fit=crop', 'desc_en' => 'Light golden honey from mustard fields.', 'desc_bn' => 'উত্তর বাংলার সরিষা ক্ষেত থেকে হালকা মধু।', 'featured' => true, 'favorite' => true, 'new' => false, 'upcoming' => false],
            ['cat' => 2, 'name_en' => 'Litchi Honey 500g', 'name_bn' => 'লিচু মধু ৫০০গ্রাম', 'price' => 580, 'discount' => 520, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1558642891-93614557805d?w=400&h=400&fit=crop', 'desc_en' => 'Sweet aromatic honey from litchi orchards.', 'desc_bn' => 'দিনাজপুরের লিচু বাগান থেকে মিষ্টি মধু।', 'featured' => true, 'favorite' => false, 'new' => true, 'upcoming' => false],
            ['cat' => 3, 'name_en' => 'Black Seed Honey 500g', 'name_bn' => 'কালিজিরা মধু ৫০০গ্রাম', 'price' => 720, 'discount' => null, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1615937695205-5b5b87d4d57b?w=400&h=400&fit=crop', 'desc_en' => 'Honey with black seed infusion.', 'desc_bn' => 'কালিজিরা মিশ্রিত মধু।', 'featured' => true, 'favorite' => true, 'new' => false, 'upcoming' => false],
            ['cat' => 4, 'name_en' => 'Mixed Flower Honey 1kg', 'name_bn' => 'মিক্সড ফ্লাওয়ার মধু ১কেজি', 'price' => 980, 'discount' => 880, 'weight' => 1000, 'unit_en' => '1kg', 'unit_bn' => '১ কেজি', 'image' => 'https://images.unsplash.com/photo-1582121681977-4070d4e4a1e5?w=400&h=400&fit=crop', 'desc_en' => 'Natural honey from mixed wildflowers.', 'desc_bn' => 'বন্য মিশ্র ফুল থেকে প্রাকৃতিক মধু।', 'featured' => false, 'favorite' => false, 'new' => true, 'upcoming' => false],
            ['cat' => 4, 'name_en' => 'Mixed Flower Honey 500g', 'name_bn' => 'মিক্সড ফ্লাওয়ার মধু ৫০০গ্রাম', 'price' => 520, 'discount' => 460, 'weight' => 500, 'unit_en' => '500g', 'unit_bn' => '৫০০ গ্রাম', 'image' => 'https://images.unsplash.com/photo-1559339352-4d10895366b3?w=400&h=400&fit=crop', 'desc_en' => 'Half-kg pack of mixed flower honey.', 'desc_bn' => 'মিক্সড ফ্লাওয়ার মধুর অর্ধেক প্যাক।', 'featured' => false, 'favorite' => false, 'new' => false, 'upcoming' => false],
            ['cat' => 0, 'name_en' => 'Premium Sundarban Honey 1kg', 'name_bn' => 'প্রিমিয়াম সুন্দরবন মধু ১কেজি', 'price' => 1450, 'discount' => 1300, 'weight' => 1000, 'unit_en' => '1kg', 'unit_bn' => '১ কেজি', 'image' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=400&h=400&fit=crop', 'desc_en' => 'Premium grade Sundarban honey.', 'desc_bn' => 'প্রিমিয়াম সুন্দরবন মধু।', 'featured' => true, 'favorite' => false, 'new' => false, 'upcoming' => true],
            ['cat' => 3, 'name_en' => 'Black Seed Premium Honey 1kg', 'name_bn' => 'কালিজিরা প্রিমিয়াম মধু ১কেজি', 'price' => 1800, 'discount' => null, 'weight' => 1000, 'unit_en' => '1kg', 'unit_bn' => '১ কেজি', 'image' => 'https://images.unsplash.com/photo-1615937695205-5b5b87d4d57b?w=400&h=400&fit=crop', 'desc_en' => 'Premium black seed honey — extra pure.', 'desc_bn' => 'প্রিমিয়াম কালিজিরা মধু।', 'featured' => false, 'favorite' => false, 'new' => false, 'upcoming' => true],
            ['cat' => 2, 'name_en' => 'Organic Litchi Honey 1kg', 'name_bn' => 'অর্গানিক লিচু মধু ১কেজি', 'price' => 1100, 'discount' => 980, 'weight' => 1000, 'unit_en' => '1kg', 'unit_bn' => '১ কেজি', 'image' => 'https://images.unsplash.com/photo-1558642891-93614557805d?w=400&h=400&fit=crop', 'desc_en' => 'Organic litchi honey from Dinajpur.', 'desc_bn' => 'দিনাজপুরের অর্গানিক লিচু মধু।', 'featured' => false, 'favorite' => false, 'new' => true, 'upcoming' => false],
        ];
        foreach ($products as $p) {
            Product::updateOrCreate(
                ['name_en' => $p['name_en']],
                [
                    'category_id' => $catRecords[$p['cat']]->id,
                    'name_bn' => $p['name_bn'],
                    'short_description_en' => substr($p['desc_en'], 0, 80),
                    'short_description_bn' => substr($p['desc_bn'], 0, 80),
                    'description_en' => $p['desc_en'], 'description_bn' => $p['desc_bn'],
                    'price' => $p['price'], 'discount_price' => $p['discount'],
                    'unit_en' => $p['unit_en'], 'unit_bn' => $p['unit_bn'], 'weight_grams' => $p['weight'],
                    'image' => $p['image'], 'stock' => 50,
                    'is_featured' => $p['featured'], 'is_favorite' => $p['favorite'], 'is_new' => $p['new'], 'is_upcoming' => $p['upcoming'],
                    'is_active' => true,
                ]
            );
        }

        // 5. Payment settings (bKash/Nagad/Rocket) — condensed
        $paymentSettings = [
            ['bkash','bKash','বিকাশ','payment',0,''], ['bkash_number','bKash Number','বিকাশ নম্বর','payment',1,'01700-000000'],
            ['bkash_account_type','Account Type','অ্যাকাউন্ট টাইপ','payment',2,'Personal'],
            ['bkash_procedure','Payment Procedure','পেমেন্ট প্রসিডিউর','payment',3,'',"1. Open bKash App or Dial *247#\n2. Send Money to: 01700-000000\n3. Enter exact amount\n4. Keep TrxID\n5. Submit TrxID in form","১. বিকাশ অ্যাপ খুলুন বা *247# ডায়াল করুন\n২. সেন্ড মানি: 01700-000000\n৩. ঠিক পরিমাণ লিখুন\n৪. TrxID সংরক্ষণ করুন\n৫. TrxID ফর্মে সাবমিট করুন"],
            ['nagad','Nagad','নগদ','payment',4,''], ['nagad_number','Nagad Number','নগদ নম্বর','payment',5,'01800-000000'],
            ['nagad_account_type','Account Type','অ্যাকাউন্ট টাইপ','payment',6,'Personal'],
            ['nagad_procedure','Payment Procedure','পেমেন্ট প্রসিডিউর','payment',7,'',"1. Open Nagad App or Dial *167#\n2. Send Money to: 01800-000000\n3. Enter exact amount\n4. Keep TrxID\n5. Submit","১. নগদ অ্যাপ খুলুন বা *167#\n২. সেন্ড মানি: 01800-000000\n৩. ঠিক পরিমাণ\n৪. TrxID সংরক্ষণ\n৫. সাবমিট"],
            ['rocket','Rocket','রকেট','payment',8,''], ['rocket_number','Rocket Number','রকেট নম্বর','payment',9,'01900-000000-1'],
            ['rocket_account_type','Account Type','অ্যাকাউন্ট টাইপ','payment',10,'Personal'],
            ['rocket_procedure','Payment Procedure','পেমেন্ট প্রসিডিউর','payment',11,'',"1. Open Rocket App or Dial *322#\n2. Send Money to: 01900-000000-1\n3. Enter exact amount\n4. Keep TrxID\n5. Submit","১. রকেট অ্যাপ বা *322#\n২. সেন্ড মানি: 01900-000000-1\n৩. ঠিক পরিমাণ\n৪. TrxID\n৫. সাবমিট"],
            ['return_policy','Return Policy','রিটার্ন পলিসি','policy',0,'','Products non-refundable once delivered unless damaged.','ডেলিভারির পর রিফান্ডযোগ্য নয় তবে ক্ষতিগ্রস্ত হলে রিফান্ড।'],
            ['warranty_policy','Warranty Policy','ওয়ারেন্টি পলিসি','policy',1,'','Keep invoice for warranty.','ইনভয়েস সংরক্ষণ করুন।'],
            ['delivery_policy','Delivery Policy','ডেলিভারি পলিসি','policy',2,'','Delivery 2-4 business days.','২-৪ কর্মদিবসে ডেলিভারি।'],
            ['complaint_policy','Complaint Policy','অভিযোগ','policy',3,'','Contact within 24hrs of delivery.','২৪ ঘণ্টার মধ্যে যোগাযোগ করুন।'],
            ['sms_webhook_token','SMS Webhook Token','SMS টোকেন','security',0,'','Auto-generated by php artisan sms:generate-token.','php artisan sms:generate-token দিয়ে তৈরি।'],
            ['sms_auto_verify_enabled','SMS Auto-Verify','SMS অটো-ভেরিফাই','security',1,'off','Set on when SMS forwarder configured.','SMS forwarder সেট হলে on করুন।'],
        ];
        foreach ($paymentSettings as $ps) {
            PaymentSetting::updateOrCreate(['key' => $ps[0]], [
                'label_en' => $ps[1], 'label_bn' => $ps[2], 'group' => $ps[3], 'sort_order' => $ps[4],
                'value' => $ps[5], 'instructions_en' => $ps[6] ?? '', 'instructions_bn' => $ps[7] ?? '',
                'is_active' => true,
            ]);
        }

        // 6. Site Settings — dynamic homepage content (admin-editable)
        $siteSettings = [
            ['hero_title_en', '100% Pure Natural Honey', 'Hero Title (EN)', 'হিরো টাইটেল (বাংলা)', 'homepage', 'text'],
            ['hero_title_bn', '১০০% খাঁটি প্রাকৃতিক মধু', 'Hero Title (BN)', '', 'homepage', 'text'],
            ['hero_subtitle_en', 'Direct from Sundarban, Mustard & Litchi gardens — delivered fresh to your door.', 'Hero Subtitle (EN)', '', 'homepage', 'textarea'],
            ['hero_subtitle_bn', 'সুন্দরবন, সরিষা ও লিচু বাগান থেকে সরাসরি — আপনার ঘরে তাজা মধু।', 'Hero Subtitle (BN)', '', 'homepage', 'textarea'],
            ['hero_slide_1_image', 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?w=800&h=500&fit=crop', 'Hero Slide 1 Image URL', '', 'hero', 'text'],
            ['hero_slide_2_image', 'https://images.unsplash.com/photo-1558642891-93614557805d?w=800&h=500&fit=crop', 'Hero Slide 2 Image URL', '', 'hero', 'text'],
            ['hero_slide_3_image', 'https://images.unsplash.com/photo-1471943311424-646960669fbc?w=800&h=500&fit=crop', 'Hero Slide 3 Image URL', '', 'hero', 'text'],
            ['why_point1_title_en', 'Direct from Source', 'Why Point 1 Title (EN)', '', 'homepage', 'text'],
            ['why_point1_title_bn', 'উৎস থেকে সরাসরি', 'Why Point 1 Title (BN)', '', 'homepage', 'text'],
            ['why_point1_desc_en', 'Collected directly from Sundarban, mustard fields and litchi orchards.', 'Why Point 1 Desc (EN)', '', 'homepage', 'textarea'],
            ['why_point1_desc_bn', 'সুন্দরবন, সরিষা ক্ষেত ও লিচু বাগান থেকে সরাসরি সংগৃহীত।', 'Why Point 1 Desc (BN)', '', 'homepage', 'textarea'],
            ['why_point2_title_en', 'Every Batch Lab Tested', 'Why Point 2 Title (EN)', '', 'homepage', 'text'],
            ['why_point2_title_bn', 'প্রতিটি ব্যাচ ল্যাব টেস্টেড', 'Why Point 2 Title (BN)', '', 'homepage', 'text'],
            ['why_point2_desc_en', 'Every batch is sent to lab for purity and quality testing.', 'Why Point 2 Desc (EN)', '', 'homepage', 'textarea'],
            ['why_point2_desc_bn', 'প্রতিটি ব্যাচ পবত্রতা ও মান যাচাইয়ে ল্যাবে পাঠানো হয়।', 'Why Point 2 Desc (BN)', '', 'homepage', 'textarea'],
            ['why_point3_title_en', 'Hygienic Packaging', 'Why Point 3 Title (EN)', '', 'homepage', 'text'],
            ['why_point3_title_bn', 'স্বাস্থ্যকর প্যাকেজিং', 'Why Point 3 Title (BN)', '', 'homepage', 'text'],
            ['why_point3_desc_en', 'From production to packaging — fully hygienic process.', 'Why Point 3 Desc (EN)', '', 'homepage', 'textarea'],
            ['why_point3_desc_bn', 'উৎপাদন থেকে প্যাকেজিং — সম্পূর্ণ স্বাস্থ্যকর প্রক্রিয়া।', 'Why Point 3 Desc (BN)', '', 'homepage', 'textarea'],
            ['hotline', '+880 1700-000000', 'Hotline Number', 'হটলাইন', 'contact', 'text'],
            ['whatsapp_number', '8801700000000', 'WhatsApp Number (with country code)', 'WhatsApp নম্বর', 'contact', 'text'],
        ];
        foreach ($siteSettings as $ss) {
            SiteSetting::updateOrCreate(['key' => $ss[0]], [
                'value' => $ss[1], 'label_en' => $ss[2], 'label_bn' => $ss[3], 'group' => $ss[4], 'type' => $ss[5],
            ]);
        }
    }
}
