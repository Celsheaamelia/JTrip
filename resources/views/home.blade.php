<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>J-TRIP</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- CONFIG (WAJIB BIAR GAK JELEK) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#0f5238",
                        secondary: "#6e5c37",
                        background: "#f8f9fa"
                    }
                }
            }
        }
    </script>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-background text-gray-800">

<!-- NAVBAR -->
<nav class="fixed w-full bg-white/80 backdrop-blur shadow z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center p-4">
        <h1 class="font-bold text-xl text-primary">J-TRIP</h1>
        <div class="hidden md:flex gap-6">
            <a href="#" class="text-primary font-bold">Beranda</a>
            <a href="#wisata">Wisata</a>
            <a href="#tentang">Tentang</a>
        </div>
        <div>
            <button class="px-4">Login</button>
            <button class="bg-primary text-white px-4 py-2 rounded">Register</button>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="relative h-screen flex items-center">

    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
         class="absolute w-full h-full object-cover">

    <div class="absolute w-full h-full bg-black/50"></div>

    <div class="relative max-w-2xl ml-10 text-white">
        <h1 class="text-5xl font-bold mb-4">
            Jelajahi Wisata Terbaik di Jember
        </h1>
        <p class="mb-6">
            Pesan tiket wisata secara online, cepat dan mudah
        </p>

        <div class="flex gap-4">
            <button class="bg-primary px-6 py-3 rounded">
                Pesan Tiket
            </button>
            <button class="border px-6 py-3 rounded">
                Lihat Destinasi
            </button>
        </div>
    </div>

</section>

<!-- FITUR -->
<section class="py-16 text-center bg-white">
    <h2 class="text-3xl font-bold mb-10">Fitur Unggulan</h2>

    <div class="grid md:grid-cols-4 gap-6 max-w-6xl mx-auto">

        <div class="bg-gray-100 p-6 rounded-xl">Booking Online</div>
        <div class="bg-gray-100 p-6 rounded-xl">QR Code</div>
        <div class="bg-gray-100 p-6 rounded-xl">Pembayaran</div>
        <div class="bg-gray-100 p-6 rounded-xl">Maps</div>

    </div>
</section>

<!-- DESTINASI -->
<section id="wisata" class="py-16 bg-gray-100">
    <div class="max-w-6xl mx-auto">

        <h2 class="text-3xl font-bold mb-10">
            Jelajahi Pesona Jember
        </h2>

        <div class="grid md:grid-cols-3 gap-6">

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden">

                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="font-bold text-lg">Pantai Papuma</h3>
                    <p class="text-gray-500 text-sm mb-3">
                        Pantai indah di Jember
                    </p>

                    <div class="flex justify-between">
                        <span class="text-primary font-bold">Rp 15.000</span>
                        <button class="bg-primary text-white px-3 py-1 rounded">
                            Detail
                        </button>
                    </div>
                </div>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden">

                <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="font-bold text-lg">Kebun Teh</h3>
                    <p class="text-gray-500 text-sm mb-3">
                        Pemandangan hijau
                    </p>

                    <div class="flex justify-between">
                        <span class="text-primary font-bold">Rp 10.000</span>
                        <button class="bg-primary text-white px-3 py-1 rounded">
                            Detail
                        </button>
                    </div>
                </div>

            </div>

            <!-- CARD -->
            <div class="bg-white rounded-2xl shadow hover:shadow-lg overflow-hidden">

                <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
                     class="h-48 w-full object-cover">

                <div class="p-4">
                    <h3 class="font-bold text-lg">Air Terjun</h3>
                    <p class="text-gray-500 text-sm mb-3">
                        Alam yang segar
                    </p>

                    <div class="flex justify-between">
                        <span class="text-primary font-bold">Rp 20.000</span>
                        <button class="bg-primary text-white px-3 py-1 rounded">
                            Detail
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- TENTANG -->
<section id="tentang" class="py-16 bg-white">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">

        <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
             class="rounded-2xl">

        <div>
            <h2 class="text-3xl font-bold mb-4">Tentang J-TRIP</h2>
            <p>
                Platform digital untuk mempermudah wisata di Jember.
            </p>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-gray-900 text-white p-10 text-center">
    <h1 class="text-xl font-bold">J-TRIP</h1>
    <p>© 2026</p>
</footer>

</body>
</html>