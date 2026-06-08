<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Barang
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('barang.store') }}" method="POST">

                    @csrf

                    <!-- Nama Barang -->
                    <div class="mb-4">
                        <label class="block font-medium mb-1">
                            Nama Barang
                        </label>

                        <input type="text"
                               name="nama_barang"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Stok -->
                    <div class="mb-4">
                        <label class="block font-medium mb-1">
                            Stok
                        </label>

                        <input type="number"
                               name="stok"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Harga -->
                    <div class="mb-4">
                        <label class="block font-medium mb-1">
                            Harga
                        </label>

                        <input type="number"
                               name="harga"
                               class="w-full border rounded p-2"
                               required>
                    </div>

                    <!-- Supplier -->
                    <div class="mb-4">

                        <label class="block font-medium mb-1">
                            Supplier
                        </label>

                        <select name="supplier_id"
                                class="w-full border rounded p-2"
                                required>

                            <option value="">
                                -- Pilih Supplier --
                            </option>

                            @foreach($suppliers as $supplier)

                                <option value="{{ $supplier->id }}">
                                    {{ $supplier->nama_supplier }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded">
                            Simpan
                        </button>

                        <a href="{{ route('barang.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>