{{-- Kategori Project --}}
<div class="mb-5">

    <label for="category_id"
           class="block font-semibold mb-2">

        Kategori Project

    </label>

    <select
        id="category_id"
        name="category_id"
        class="w-full border border-gray-300
               rounded-lg px-4 py-2
               focus:border-indigo-500
               focus:ring-indigo-500"
    >

        <option value="">
            -- Pilih Kategori --
        </option>

        @foreach ($categories as $category)

            <option
                value="{{ $category->id }}"
                @selected(
                    old('category_id', $project->category_id ?? '')
                    == $category->id
                )
            >

                {{ $category->name }}

            </option>

        @endforeach

    </select>

    @error('category_id')

        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>

    @enderror

</div>


{{-- Skills Project --}}
<div class="mb-5">

    <label class="block font-semibold mb-2">

        Skills

    </label>

    <p class="text-sm text-gray-500 mb-3">

        Pilih satu atau lebih teknologi yang digunakan.

    </p>

    {{-- Penanda bahwa form skills dikirim --}}
    <input type="hidden" name="skills_form" value="1">

    @php
        $selectedSkills = old('skills_form')
            ? (array) old('skills', [])
            : (isset($project)
                ? $project->skills->pluck('id')->all()
                : []);
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

        @forelse ($skills as $skill)

            <label
                for="skill-{{ $skill->id }}"
                class="flex items-center gap-3
                       border border-gray-300
                       rounded-lg p-3
                       cursor-pointer
                       hover:bg-indigo-50"
            >

                <input
                    type="checkbox"
                    id="skill-{{ $skill->id }}"
                    name="skills[]"
                    value="{{ $skill->id }}"
                    @checked(in_array($skill->id, $selectedSkills))
                    class="rounded border-gray-300
                           text-indigo-600
                           focus:ring-indigo-500"
                >

                <span class="text-gray-700">

                    {{ $skill->name }}

                </span>

            </label>

        @empty

            <p class="text-sm text-gray-500">

                Belum ada data skill.

            </p>

        @endforelse

    </div>

    @error('skills')

        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>

    @enderror

    @error('skills.*')

        <p class="text-red-500 text-sm mt-1">
            {{ $message }}
        </p>

    @enderror

</div>