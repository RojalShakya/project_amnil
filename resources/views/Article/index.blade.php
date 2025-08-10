<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Article') }}
        </h2>
        <form action="" method="GET">
        <input type="text" name="query" placeholder="Search by name or email" value="{{ request('query') }}">
        <button type="submit">Search</button>
        </form>
        <table class="min-w-full bg-white shadow rounded-lg overflow-hidden">
            <thead class="bg-gray-200">
            <tr>
                <th class="py-3 px-4 text-left">Title</th>
                <th class="py-3 px-4 text-left">Content</th>
                <th class="py-3 px-4 text-left">Image</th>
                <th class="py-3 px-4 text-left">Category</th>
                <th class="py-3 px-4 text-left">Action</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($articles as $article)
                <tr class="border-t hover:bg-gray-50">
                    <td class="py-3 px-4">{{ $article->title }}</td>
                    <td class="py-3 px-4">{{ Str::limit($article->content, 60) }}</td>
                    <td class="py-3 px-4">
                        @if ($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="image" class="h-10 w-10 object-cover rounded">
                        @else
                            <span class="text-sm text-gray-500">No Image</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">{{ $article->category->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">No articles found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </x-slot>
</x-app-layout>
