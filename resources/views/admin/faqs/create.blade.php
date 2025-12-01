@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold mb-6">Tambah FAQ Baru</h2>

        <form action="{{ route('admin.faqs.store') }}" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pertanyaan</label>
                <input type="text" name="question" value="{{ old('question') }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                @error('question')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Jawaban</label>
                <textarea name="answer" rows="5" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">{{ old('answer') }}</textarea>
                @error('answer')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

          

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.faqs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</a>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection