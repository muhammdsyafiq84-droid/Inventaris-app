<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Data Supplier
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('supplier.update', $supplier->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <!-- Nama Supplier -->
                    <div class="mb-4">

                        <label class="block font-medium mb-1">
                            Nama Supplier
                        </label>

                        <input type="text"
                               name="nama_supplier"
                               value="{{ $supplier->nama_supplier }}"
                               class="w-full border rounded p-2"
                               required>

                    </div>

                    <!-- Telepon -->
                    <div class="mb-4">

                        <label class="block font-medium mb-1">
                            Telepon
                        </label>

                        <input type="text"
                               name="telepon"
                               value="{{ $supplier->telepon }}"
                               class="w-full border rounded p-2"
                               required>

                    </div>

                    <!-- Alamat -->
                    <div class="mb-4">

                        <label class="block font-medium mb-1">
                            Alamat
                        </label>

                        <textarea name="alamat"
                                  class="w-full border rounded p-2"
                                  rows="4"
                                  required>{{ $supplier->alamat }}</textarea>

                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-2">

                        <button type="submit"
                                class="bg-yellow-500 text-white px-4 py-2 rounded">
                            Update
                        </button>

                        <a href="{{ route('supplier.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>