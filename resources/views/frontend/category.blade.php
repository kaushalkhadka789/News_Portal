<x-frontend-layout :title="$category->title" :description="$category->meta_description" :keywords="$category->meta_keywords">
    <section>
        <div class="container grid grid-cols-3 py-10 gap-8">
            <div class="col-span-2 space-y-6">
                @foreach (
                    $articles as $article)
                    <x-article-card :article="$article" />
                @endforeach
                {{ $articles->links() }}
            </div>

            {{-- Advertise --}}
            <div class="space-y-6">
                @foreach ($advertises as $ad)
                    <div class="bg-white rounded-xl shadow-md p-3 flex flex-col items-center border border-gray-100">
                        <div class="w-full flex justify-between items-center mb-2">
                            <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-1 rounded">विज्ञापन</span>
                            @if($ad->redirect_url)
                                <a href="{{ $ad->redirect_url }}" target="_blank" class="text-xs text-blue-500 hover:underline">Visit</a>
                            @endif
                        </div>
                        <a href="{{ $ad->redirect_url }}" target="_blank" class="block w-full">
                            <img src="{{ asset($ad->image) }}" alt="Ad Image" class="rounded-lg w-full object-cover max-h-56 transition-transform duration-300 hover:scale-105 shadow-sm">
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-frontend-layout>
