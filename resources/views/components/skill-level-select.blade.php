@props(['selected'])

<div>
    <label for="level" class="mb-2 block text-sm font-bold text-[#0f172a]">Skill Level</label>
    <select name="level" id="level" required class="w-full border-2 border-[#0f172a] bg-white px-4 py-3 font-bold text-[#0f172a] shadow-[2px_2px_0px_#0f172a] focus:ring-2 focus:ring-[#2563eb]">
        @foreach(\App\Enums\SkillLevel::cases() as $level)
            <option value="{{ $level->value }}" @selected($selected === $level->value)>{{ $level->name }}</option>
        @endforeach
    </select>
</div>
