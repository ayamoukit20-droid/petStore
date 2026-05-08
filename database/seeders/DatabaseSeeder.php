<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin PetStore',
            'email' => 'admin@petstore.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'adresse' => '123 Pet Avenue, Animal City',
            'telephone' => '+1 555-0100',
        ]);

        // Clients
        $clients = [];
        $clients[] = User::create(['name'=>'Sarah Johnson','email'=>'sarah@example.com','password'=>Hash::make('password'),'role'=>'client','adresse'=>'456 Oak Street, Springfield','telephone'=>'+1 555-0101']);
        $clients[] = User::create(['name'=>'Mike Wilson','email'=>'mike@example.com','password'=>Hash::make('password'),'role'=>'client','adresse'=>'789 Elm Road, Portland','telephone'=>'+1 555-0102']);
        $clients[] = User::create(['name'=>'Emma Davis','email'=>'emma@example.com','password'=>Hash::make('password'),'role'=>'client','adresse'=>'321 Pine Lane, Seattle','telephone'=>'+1 555-0103']);

        // Categories
        $toys = Category::create(['nom_categorie'=>'Toys','description'=>'Fun and interactive toys for your pets']);
        $food = Category::create(['nom_categorie'=>'Food','description'=>'Premium nutrition for healthy pets']);
        $beds = Category::create(['nom_categorie'=>'Beds','description'=>'Comfortable beds and sleeping accessories']);
        $grooming = Category::create(['nom_categorie'=>'Grooming','description'=>'Grooming tools and hygiene products']);

        // Products - Toys
        $p1 = Product::create(['nom_produit'=>'Squeaky Dog Bone','description'=>'Durable rubber bone with squeaker. Perfect for fetch and chew time!','prix'=>14.99,'ancien_prix'=>19.99,'stock'=>45,'en_vedette'=>true,'id_categorie'=>$toys->id_categorie]);
        $p2 = Product::create(['nom_produit'=>'Feather Cat Teaser','description'=>'Interactive feather wand toy that drives cats wild.','prix'=>9.99,'stock'=>60,'en_vedette'=>true,'id_categorie'=>$toys->id_categorie]);
        $p3 = Product::create(['nom_produit'=>'Rope Tug Toy','description'=>'Heavy-duty cotton rope for tug-of-war. Great for dental health.','prix'=>12.49,'stock'=>35,'en_vedette'=>false,'id_categorie'=>$toys->id_categorie]);
        $p4 = Product::create(['nom_produit'=>'Interactive Puzzle Ball','description'=>'Treat-dispensing puzzle ball to keep your pet mentally stimulated.','prix'=>18.99,'ancien_prix'=>24.99,'stock'=>28,'en_vedette'=>true,'id_categorie'=>$toys->id_categorie]);
        $p5 = Product::create(['nom_produit'=>'Catnip Mouse Set','description'=>'Set of 3 plush mice filled with organic catnip.','prix'=>7.99,'stock'=>80,'en_vedette'=>false,'id_categorie'=>$toys->id_categorie]);

        // Products - Food
        $p6 = Product::create(['nom_produit'=>'Premium Dog Kibble','description'=>'All-natural chicken and rice formula. No artificial preservatives.','prix'=>49.99,'ancien_prix'=>59.99,'stock'=>30,'en_vedette'=>true,'id_categorie'=>$food->id_categorie]);
        $p7 = Product::create(['nom_produit'=>'Gourmet Cat Food Pack','description'=>'Variety pack of 12 gourmet wet food pouches. Grain-free recipe.','prix'=>34.99,'stock'=>42,'en_vedette'=>true,'id_categorie'=>$food->id_categorie]);
        $p8 = Product::create(['nom_produit'=>'Organic Dog Treats','description'=>'Healthy peanut butter and pumpkin biscuits. Made with love.','prix'=>11.99,'stock'=>55,'en_vedette'=>false,'id_categorie'=>$food->id_categorie]);
        $p9 = Product::create(['nom_produit'=>'Salmon Oil Supplement','description'=>'Wild-caught salmon oil for healthy skin and shiny coat.','prix'=>19.99,'ancien_prix'=>24.99,'stock'=>38,'en_vedette'=>true,'id_categorie'=>$food->id_categorie]);
        $p10 = Product::create(['nom_produit'=>'Bird Seed Mix','description'=>'Premium blend of seeds and dried fruits for parakeets and canaries.','prix'=>8.99,'stock'=>50,'en_vedette'=>false,'id_categorie'=>$food->id_categorie]);

        // Products - Beds
        $p11 = Product::create(['nom_produit'=>'Cozy Donut Pet Bed','description'=>'Ultra-soft plush donut bed with anti-anxiety raised rim.','prix'=>39.99,'ancien_prix'=>54.99,'stock'=>20,'en_vedette'=>true,'id_categorie'=>$beds->id_categorie]);
        $p12 = Product::create(['nom_produit'=>'Orthopedic Memory Foam Bed','description'=>'Medical-grade memory foam for senior pets with joint issues.','prix'=>69.99,'stock'=>15,'en_vedette'=>true,'id_categorie'=>$beds->id_categorie]);
        $p13 = Product::create(['nom_produit'=>'Cat Window Perch','description'=>'Suction cup window hammock so your cat can watch the world.','prix'=>24.99,'stock'=>32,'en_vedette'=>false,'id_categorie'=>$beds->id_categorie]);
        $p14 = Product::create(['nom_produit'=>'Heated Pet Pad','description'=>'Self-warming thermal pad for cold nights. Machine washable.','prix'=>29.99,'ancien_prix'=>39.99,'stock'=>25,'en_vedette'=>false,'id_categorie'=>$beds->id_categorie]);

        // Products - Grooming
        $p15 = Product::create(['nom_produit'=>'Deshedding Brush','description'=>'Professional-grade deshedding tool that reduces shedding by 90%.','prix'=>22.99,'ancien_prix'=>29.99,'stock'=>40,'en_vedette'=>true,'id_categorie'=>$grooming->id_categorie]);
        $p16 = Product::create(['nom_produit'=>'Oatmeal Shampoo','description'=>'Soothing oatmeal and aloe vera shampoo for sensitive skin.','prix'=>14.99,'stock'=>48,'en_vedette'=>false,'id_categorie'=>$grooming->id_categorie]);
        $p17 = Product::create(['nom_produit'=>'Pet Nail Clipper Set','description'=>'Stainless steel clippers with safety guard and nail file.','prix'=>11.99,'stock'=>55,'en_vedette'=>false,'id_categorie'=>$grooming->id_categorie]);
        $p18 = Product::create(['nom_produit'=>'Dental Care Kit','description'=>'Complete kit with toothbrush, toothpaste, and finger brush.','prix'=>16.99,'ancien_prix'=>21.99,'stock'=>35,'en_vedette'=>true,'id_categorie'=>$grooming->id_categorie]);
        $p19 = Product::create(['nom_produit'=>'Flea & Tick Collar','description'=>'8-month protection waterproof collar. Safe for dogs and cats.','prix'=>27.99,'stock'=>30,'en_vedette'=>false,'id_categorie'=>$grooming->id_categorie]);
        $p20 = Product::create(['nom_produit'=>'Pet Cologne Spray','description'=>'Fresh-scented deodorizing spray. Long-lasting freshness.','prix'=>9.99,'stock'=>60,'en_vedette'=>false,'id_categorie'=>$grooming->id_categorie]);

        // Sample Orders
        $order1 = Order::create(['id_client'=>$clients[0]->id,'total'=>64.98,'statut'=>'livrée']);
        OrderItem::create(['id_commande'=>$order1->id_commande,'id_produit'=>$p1->id_produit,'quantite'=>1,'sous_total'=>14.99]);
        OrderItem::create(['id_commande'=>$order1->id_commande,'id_produit'=>$p6->id_produit,'quantite'=>1,'sous_total'=>49.99]);

        $order2 = Order::create(['id_client'=>$clients[1]->id,'total'=>79.98,'statut'=>'expédiée']);
        OrderItem::create(['id_commande'=>$order2->id_commande,'id_produit'=>$p11->id_produit,'quantite'=>2,'sous_total'=>79.98]);

        $order3 = Order::create(['id_client'=>$clients[2]->id,'total'=>37.98,'statut'=>'en attente']);
        OrderItem::create(['id_commande'=>$order3->id_commande,'id_produit'=>$p15->id_produit,'quantite'=>1,'sous_total'=>22.99]);
        OrderItem::create(['id_commande'=>$order3->id_commande,'id_produit'=>$p2->id_produit,'quantite'=>1,'sous_total'=>9.99]);
        OrderItem::create(['id_commande'=>$order3->id_commande,'id_produit'=>$p5->id_produit,'quantite'=>1,'sous_total'=>7.99]);

        $order4 = Order::create(['id_client'=>$clients[0]->id,'total'=>69.99,'statut'=>'livrée']);
        OrderItem::create(['id_commande'=>$order4->id_commande,'id_produit'=>$p12->id_produit,'quantite'=>1,'sous_total'=>69.99]);
    }
}
