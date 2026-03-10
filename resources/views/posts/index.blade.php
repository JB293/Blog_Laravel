<x-default-layout>
    <div class="space-y-10 md:space-y-16">
        @forelse ($posts as $post )
        <x-post :post="$post" list />
        @empty
            <p class="text-center text-shadow-violet-600">Aucun résultat.</p>
        @endforelse($posts as $post)
         {{ $posts->links() }}

        {{-- Fin du post --}}

    </div>

        </x-default-layout>
