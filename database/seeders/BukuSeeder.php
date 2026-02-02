<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('buku')->insert([
            [
                'id_buku' => 1,
                'kode_buku' => 'BK001',
                'judul_buku' => 'Laravel untuk Pemula',
                'penulis' => 'Fahmy',
                'penerbit' => 'Tech Press',
                'tanggal_terbit' => '2023-01-01',
                'kategori_id' => 2,
                'stok' => 10,
                'created_at' => now(),
                'updated_at' => now(),
                'sampul'=>'1.jpg',
                'deskripsi' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quibusdam, voluptatibus nam! Recusandae fuga nisi et distinctio, beatae temporibus corrupti eum voluptas dicta perferendis. Quos placeat quibusdam, aspernatur dicta unde odio rerum ex impedit facere repellat fugit quisquam, labore atque similique quod libero suscipit nam, non nobis. Porro illo architecto commodi nemo maxime nobis, iusto, non minima, ratione dolore molestiae eveniet amet numquam repellendus cupiditate voluptatum quia ipsa aspernatur delectus assumenda reprehenderit? Ex quae, harum vel blanditiis ratione repellendus aliquid esse, eligendi magnam fuga vitae nobis cumque beatae ipsam consequuntur nihil tempora perspiciatis. Culpa harum odit accusamus voluptatem voluptas consequatur aliquam iusto ipsa officia rem blanditiis nihil tempora omnis veniam, delectus, perspiciatis repudiandae ipsam, aspernatur vel amet. Quos necessitatibus, reprehenderit corporis magni, deserunt natus temporibus atque, aliquid aut quae placeat accusantium ea totam excepturi impedit voluptates ullam iste eveniet. Quibusdam nobis consequuntur corporis blanditiis alias hic doloribus nostrum ducimus. A explicabo fugiat blanditiis praesentium voluptas eligendi voluptatibus accusamus earum necessitatibus aperiam pariatur, laudantium soluta sit eum, libero minus. Ipsum repudiandae repellat maiores velit placeat? Eligendi mollitia maiores aspernatur quo dolore temporibus odit quibusdam atque natus magni, possimus a voluptatibus vel! Atque illum accusamus veritatis soluta nisi labore molestias cumque ipsam ducimus dolor nostrum blanditiis fugiat similique, modi corporis dicta. Ut dolor eum rem ex distinctio tenetur harum esse nulla labore illo libero saepe nesciunt, placeat voluptatum maiores? Maiores magni aliquid fugit harum consectetur. Sequi quis id hic a esse. Iste eos ipsum atque ex amet eaque a enim eligendi illo laudantium.'
            ],
        ]);
    }
}
