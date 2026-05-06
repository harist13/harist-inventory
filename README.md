CARA MENJALANKAN PROJEK
1. jalankan perintah untuk clone projek berikut: git clone https://github.com/harist13/harist-inventory.git (di cmd anda dengan lokasi di httdocs(XAMPP) atau di www(laragon))
2. composer update
3. untuk nama db harist_inventory
4. php artisan migrate dan db:seed
5. php artisan serve (agar bisa lihat hasil di local)

TERDAPAT FITUR INVENTORY SEBAGAI BERIKUT
1. login/register
2. dashboard
3. lihat dan tambah data produk, untuk edit produk hanya dibagian edit stok dengan menambahkan jumlah atau mengurangi stok produk
4. lihat, tambah dan edit data pesanan
5. lihat laporan
