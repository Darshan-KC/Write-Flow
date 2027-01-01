{{-- <div> --}}
    {{-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant --}}
{{-- </div> --}}



<div class="min-h-screen bg-gray-50 px-6 py-8">
    <div class="mx-auto max-w-5xl">

        {{-- Header --}}
        <div class="mb-8">
            <a href="{{ route('prompts.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Back to templates
            </a>

            <div class="mt-4 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        Version History
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        {{ $template->name }}
                    </p>
                </div>

                <a href="{{ route('prompts.edit', $template) }}"
                   class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Edit Template
                </a>
            </div>
        </div>

        {{-- Flash message --}}
        @if (session()->has('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- Version summary --}}
        <div class="mb-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border bg-white p-5">
                <p class="text-sm text-gray-500">Total Versions</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $versions->count() }}
                </p>
            </div>

            <div class="rounded-xl border bg-white p-5">
                <p class="text-sm text-gray-500">Active Version</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $versions->firstWhere('is_active', true)?->version_number
                        ? 'v' . $versions->firstWhere('is_active', true)->version_number
                        : 'None' }}
                </p>
            </div>

            <div class="rounded-xl border bg-white p-5">
                <p class="text-sm text-gray-500">Template Status</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    {{ $template->is_active ? 'Active' : 'Inactive' }}
                </p>
            </div>
        </div>

        {{-- Version list --}}
        <div class="space-y-4">
            @forelse ($versions as $version)
                <section wire:key="version-{{ $version->id }}"
                         class="overflow-hidden rounded-xl border bg-white shadow-sm">

                    {{-- Version heading --}}
                    <div class="flex flex-col justify-between gap-3 border-b p-5 sm:flex-row sm:items-center">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-semibold text-gray-900">
                                    Version {{ $version->version_number }}
                                </h2>

                                @if ($version->is_active)
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        Inactive
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 text-xs text-gray-500">
                                Created {{ $version->created_at->format('M d, Y h:i A') }}
                            </p>
                        </div>

                        @unless ($version->is_active)
                            <button
                                type="button"
                                wire:click="activateVersion({{ $version->id }})"
                                wire:confirm="Are you sure you want to activate version {{ $version->version_number }}?"
                                wire:loading.attr="disabled"
                                class="rounded-lg border border-blue-600 px-4 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50 disabled:opacity-50"
                            >
                                Activate Version
                            </button>
                        @endunless
                    </div>

                    {{-- Prompt details --}}
                    <div class="space-y-4 p-5">

                        <details>
                            <summary class="cursor-pointer text-sm font-semibold text-gray-700">
                                System Prompt
                            </summary>

                            <pre class="mt-3 overflow-x-auto whitespace-pre-wrap rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $version->system_prompt ?: 'No system prompt.' }}</pre>
                        </details>

                        <details>
                            <summary class="cursor-pointer text-sm font-semibold text-gray-700">
                                User Prompt
                            </summary>

                            <pre class="mt-3 overflow-x-auto whitespace-pre-wrap rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ $version->user_prompt }}</pre>
                        </details>

                        <details>
                            <summary class="cursor-pointer text-sm font-semibold text-gray-700">
                                Variables ({{ count($version->variables ?? []) }})
                            </summary>

                            <pre class="mt-3 overflow-x-auto whitespace-pre-wrap rounded-lg bg-gray-50 p-4 text-sm text-gray-700">{{ json_encode($version->variables ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </details>

                    </div>
                </section>
            @empty
                <div class="rounded-xl border bg-white p-12 text-center">
                    <h2 class="font-semibold text-gray-800">
                        No versions found
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        This template does not have any prompt versions yet.
                    </p>
                </div>
            @endforelse
        </div>

    </div>
</div>
