<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Tombol Tambah -->
                <a href="{{ route('barang.create') }}"
                   class="bg-blue-500 text-white px-4 py-2 rounded">
                    Tambahkan Barang
                </a>

                <!-- Tabel -->
                <table class="min-w-full mt-4 border">

                    <thead>
                        <tr class="border-b bg-gray-100">
                            <th class="p-3 text-left">Nama Barang</th>
                            <th class="p-3 text-left">Stok</th>
                            <th class="p-3 text-left">Harga</th>
                            <th class="p-3 text-left">Supplier</th>
                            <th class="p-3 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($barangs as $barang)

                        <tr class="border-b">

                            <td class="p-3">
                                {{ $barang->nama_barang }}
                            </td>

                            <td class="p-3">
                                {{ $barang->stok }}
                            </td>

                            <td class="p-3">
                                Rp {{ number_format($barang->harga) }}
                            </td>

                            <td class="p-3">
                                {{ $barang->supplier->nama_supplier }}
                            </td>

                            <td class="p-3 flex gap-2">

                                <!-- Tombol Edit -->
                                <a href="{{ route('barang.edit', $barang->id) }}"
                                   class="text-green-500">
                                    Edit
                                </a>

                                <!-- Tombol Hapus Khusus Admin -->
                                @if(Auth::user()->role == 'admin')

                                <form action="{{ route('barang.destroy', $barang->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-500"
                                            onclick="return confirm('Yakin hapus data?')">
                                        Hapus
                                    </button>

                                </form>

                                @endif

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-app-layout>