{{-- <div> --}}
{{-- Simplicity is the essence of happiness. - Cedric Bledsoe --}}
{{-- </div> --}}


<div class="min-h-screen bg-gray-50 px-6 py-8">
    <div class="mx-auto max-w-7xl">

        {{-- Page heading --}}
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Prompt Templates
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage your reusable AI prompts and workflows.
                </p>
            </div>
        </div>
        <a href="{{ route('prompts.create') }}"
            class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Create Template
        </a>

        {{-- Search and filters --}}
        <div class="mb-6 flex flex-col gap-3 sm:flex-row">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search prompt templates..."
                class="w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">

            <select wire:model.live="category" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm">
                <option value="">All categories</option>

                @foreach ($categories as $item)
                    <option value="{{ $item }}">
                        {{ $item }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Templates table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead class="border-b bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-6 py-4 font-semibold">Template</th>
                            <th class="px-6 py-4 font-semibold">Category</th>
                            <th class="px-6 py-4 font-semibold">Versions</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold">Created</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($templates as $template)
                            <tr wire:key="template-{{ $template->id }}" class="hover:bg-gray-50">

                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ $template->name }}
                                    </div>

                                    <div class="mt-1 max-w-md truncate text-gray-500">
                                        {{ $template->description ?? 'No description provided.' }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                        {{ $template->category }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $template->versions_count }}
                                </td>

                                <td class="px-6 py-4">
                                    @if ($template->is_active)
                                        <span
                                            class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                            Active
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                            Inactive
                                        </span>
                                    @endif
                                    <a href="{{ route('prompts.edit', $template) }}"
                                        class="text-sm font-medium text-blue-600 hover:underline">
                                        Edit
                                    </a>
                                </td>

                                <td class="px-6 py-4 text-gray-500">
                                    {{ $template->created_at->format('M d, Y') }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="font-medium text-gray-700">
                                        No prompt templates found.
                                    </p>

                                    <p class="mt-1 text-gray-500">
                                        Try changing your search or category filter.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $templates->links() }}
            </div>

        </div>
    </div>
</div>
