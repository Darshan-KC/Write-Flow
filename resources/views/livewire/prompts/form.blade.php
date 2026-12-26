{{-- <div> --}}
    {{-- Do what you can, with what you have, where you are. - Theodore Roosevelt --}}
{{-- </div> --}}


<div class="min-h-screen bg-gray-50 px-6 py-8">
    <div class="mx-auto max-w-5xl">

        <div class="mb-8">
            <a href="{{ route('prompts.index') }}"
               class="text-sm text-blue-600 hover:underline">
                ← Back to templates
            </a>

            <h1 class="mt-3 text-2xl font-bold text-gray-900">
                {{ $templateId ? 'Edit Prompt Template' : 'Create Prompt Template' }}
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Configure reusable prompts and their dynamic variables.
            </p>
        </div>

        @if (session()->has('success'))
            <div class="mb-6 rounded-lg bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit="save" class="space-y-6">

            {{-- Basic information --}}
            <section class="rounded-xl border bg-white p-6 shadow-sm">
                <h2 class="mb-5 text-lg font-semibold text-gray-900">
                    Basic Information
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            Template Name
                        </label>

                        <input wire:model="name"
                               type="text"
                               placeholder="Blog Outline Generator"
                               class="w-full rounded-lg border-gray-300">

                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            Description
                        </label>

                        <textarea wire:model="description"
                                  rows="3"
                                  placeholder="Describe what this prompt does..."
                                  class="w-full rounded-lg border-gray-300"></textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-medium">
                                Category
                            </label>

                            <select wire:model="category"
                                    class="w-full rounded-lg border-gray-300">
                                <option value="General">General</option>
                                <option value="Writing">Writing</option>
                                <option value="Development">Development</option>
                                <option value="Business">Business</option>
                                <option value="Productivity">Productivity</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-2 pt-7">
                            <input wire:model="isActive"
                                   type="checkbox"
                                   id="isActive"
                                   class="rounded border-gray-300">

                            <label for="isActive" class="text-sm">
                                Template is active
                            </label>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Prompt content --}}
            <section class="rounded-xl border bg-white p-6 shadow-sm">
                <h2 class="mb-5 text-lg font-semibold text-gray-900">
                    Prompt Configuration
                </h2>

                <div class="space-y-5">
                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            System Prompt
                        </label>

                        <textarea wire:model="systemPrompt"
                                  rows="5"
                                  placeholder="You are an expert content writer..."
                                  class="w-full rounded-lg border-gray-300 font-mono text-sm"></textarea>

                        @error('systemPrompt')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium">
                            User Prompt
                        </label>

                        <textarea wire:model="userPrompt"
                                  rows="8"
                                  placeholder="Write a blog outline about {{ topic }}..."
                                  class="w-full rounded-lg border-gray-300 font-mono text-sm"></textarea>

                        @error('userPrompt')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-gray-500">
                            Use variables like @{{ topic }} and @{{ audience }}
                            in your prompt.
                        </p>
                    </div>
                </div>
            </section>

            {{-- Dynamic variables --}}
            <section class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            Dynamic Variables
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Define values users will provide when running this prompt.
                        </p>
                    </div>

                    <button type="button"
                            wire:click="addVariable"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        + Add Variable
                    </button>
                </div>

                <div class="space-y-5">
                    @foreach ($variables as $index => $variable)
                        <div wire:key="variable-{{ $index }}"
                             class="rounded-lg border border-gray-200 bg-gray-50 p-4">

                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="font-medium">
                                    Variable {{ $index + 1 }}
                                </h3>

                                <button type="button"
                                        wire:click="removeVariable({{ $index }})"
                                        class="text-sm text-red-600 hover:underline">
                                    Remove
                                </button>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-sm">
                                        Variable Name
                                    </label>

                                    <input wire:model="variables.{{ $index }}.name"
                                           placeholder="topic"
                                           class="w-full rounded-lg border-gray-300">

                                    @error("variables.$index.name")
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-1 block text-sm">
                                        Display Label
                                    </label>

                                    <input wire:model="variables.{{ $index }}.label"
                                           placeholder="Blog Topic"
                                           class="w-full rounded-lg border-gray-300">

                                    @error("variables.$index.label")
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="mb-1 block text-sm">
                                        Input Type
                                    </label>

                                    <select wire:model.live="variables.{{ $index }}.type"
                                            class="w-full rounded-lg border-gray-300">
                                        <option value="text">Text</option>
                                        <option value="textarea">Textarea</option>
                                        <option value="select">Select</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1 block text-sm">
                                        Default Value
                                    </label>

                                    <input wire:model="variables.{{ $index }}.default"
                                           placeholder="Optional default value"
                                           class="w-full rounded-lg border-gray-300">
                                </div>
                            </div>

                            @if ($variable['type'] === 'select')
                                <div class="mt-4">
                                    <label class="mb-2 block text-sm font-medium">
                                        Select Options
                                    </label>

                                    @foreach ($variable['options'] ?? [] as $optionIndex => $option)
                                        <div class="mb-2 flex gap-2">
                                            <input
                                                wire:model="variables.{{ $index }}.options.{{ $optionIndex }}"
                                                placeholder="Enter option"
                                                class="w-full rounded-lg border-gray-300">

                                            <button type="button"
                                                    wire:click="removeOption({{ $index }}, {{ $optionIndex }})"
                                                    class="text-sm text-red-600">
                                                Remove
                                            </button>
                                        </div>
                                    @endforeach

                                    <button type="button"
                                            wire:click="addOption({{ $index }})"
                                            class="text-sm font-medium text-blue-600">
                                        + Add option
                                    </button>
                                </div>
                            @endif

                            <div class="mt-4">
                                <label class="flex items-center gap-2 text-sm">
                                    <input type="checkbox"
                                           wire:model="variables.{{ $index }}.required"
                                           class="rounded border-gray-300">

                                    Required field
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                @error('variables')
                    <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </section>

            {{-- Submit --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('prompts.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium">
                    Cancel
                </a>

                <button type="submit"
                        wire:loading.attr="disabled"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">
                    <span wire:loading.remove>
                        {{ $templateId ? 'Update Template' : 'Create Template' }}
                    </span>

                    <span wire:loading>
                        Saving...
                    </span>
                </button>
            </div>

        </form>
    </div>
</div>

