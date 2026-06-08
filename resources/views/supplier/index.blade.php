<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Data Supplier
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Tombol Tambah -->
                <a href="{{ route('supplier.create') }}"
                   class="bg-blue-500 text-white px-4 py-2 rounded">
                    Tambahkan Supplier
                </a>

                <!-- Tabel -->
                <table class="min-w-full mt-4 border">

                    <thead>
                        <tr class="bg-gray-100 border-b">

                            <th class="p-3 text-left">
                                Nama Supplier
                            </th>

                            <th class="p-3 text-left">
                                Telepon
                            </th>

                            <th class="p-3 text-left">
                                Alamat
                            </th>

                            <th class="p-3 text-left">
                                Aksi
                            </th>

                        </tr>
                    </thead>

                    <tbody>

                        @foreach($suppliers as $supplier)

                        <tr class="border-b">

                            <td class="p-3">
                                {{ $supplier->nama_supplier }}
                            </td>

                            <td class="p-3">
                                {{ $supplier->telepon }}
                            </td>

                            <td class="p-3">
                                {{ $supplier->alamat }}
                            </td>

                            <td class="p-3 flex gap-2">

                                <!-- Edit -->
                                <a href="{{ route('supplier.edit', $supplier->id) }}"
                                   class="text-green-500">
                                    Edit
                                </a>

                                <!-- Hapus -->
                                <form action="{{ route('supplier.destroy', $supplier->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-500"
                                            onclick="return confirm('Yakin hapus supplier?')">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>