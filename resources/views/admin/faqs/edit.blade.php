@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
<div class="p-6 max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Pertanyaan Umum</h2>

        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="question" class="block text-sm font-medium text-gray-700 mb-1">
                    Pertanyaan
                </label>
                <input
                    type="text"
                    name="question"
                    id="question"
                    value="{{ old('question', $faq->question) }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                >
                @error('question')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label for="answer" class="block text-sm font-medium text-gray-700 mb-1">
                    Jawaban
                </label>
                <textarea
                    name="answer"
                    id="answer"
                    rows="6"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                >{{ old('answer', $faq->answer) }}</textarea>
                @error('answer')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>


            <div class="flex justify-end gap-3">
                <a
                    href="{{ route('admin.faqs.index') }}"
                    class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
                >
                    Perbarui FAQ
                </button>
            </div>
        </form>
    </div>
</div>
@endsection