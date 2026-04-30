@php
    $habit = $habit ?? null;
    $weekdays = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
    $colors = ['#6366f1','#10b981','#ef4444','#f59e0b','#8b5cf6','#ec4899','#14b8a6','#0ea5e9','#84cc16','#f97316'];
@endphp

<div class="grid md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Name *</label>
        <input name="name" required value="{{ old('name', $habit?->name) }}"
               placeholder="e.g. Drink water"
               class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500">
        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" rows="2"
                  class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-brand-500">{{ old('description', $habit?->description) }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Category</label>
        <select name="category_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            <option value="">— None —</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $habit?->category_id) == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Priority</label>
        <select name="priority" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
            @foreach(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High'] as $val => $label)
                <option value="{{ $val }}" @selected(old('priority', $habit?->priority ?? 'normal') === $val)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">Color</label>
        <div class="flex gap-2 flex-wrap">
            @foreach($colors as $c)
                <label class="cursor-pointer">
                    <input type="radio" name="color" value="{{ $c }}" class="peer sr-only"
                           @checked(old('color', $habit?->color ?? '#6366f1') === $c)>
                    <span class="block w-8 h-8 rounded-full ring-offset-2 peer-checked:ring-2 ring-slate-900 transition"
                          style="background: {{ $c }}"></span>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Type -->
    <div class="md:col-span-2 border-t border-slate-200 pt-4">
        <label class="block text-sm font-medium mb-2">Habit type</label>
        <div class="grid grid-cols-3 gap-2" x-data>
            @foreach([
                'yes_no' => ['Yes / No', 'Simple done or not'],
                'numeric' => ['Numeric', 'Track a number (glasses, pages)'],
                'timer' => ['Timer', 'Track minutes / hours'],
            ] as $val => $info)
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="{{ $val }}" class="peer sr-only" data-type-radio
                           @checked(old('type', $habit?->type ?? 'yes_no') === $val)>
                    <div class="border-2 border-slate-200 peer-checked:border-brand-500 peer-checked:bg-brand-50 rounded-lg p-3 text-center transition">
                        <div class="font-medium text-sm">{{ $info[0] }}</div>
                        <div class="text-xs text-slate-500 mt-1">{{ $info[1] }}</div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Target (numeric/timer) -->
    <div data-numeric-fields class="md:col-span-2 grid md:grid-cols-3 gap-4 {{ in_array(old('type', $habit?->type ?? 'yes_no'), ['numeric', 'timer']) ? '' : 'hidden' }}">
        <div>
            <label class="block text-sm font-medium mb-1">Target value</label>
            <input name="target_value" type="number" step="0.01" min="0"
                   value="{{ old('target_value', $habit?->target_value) }}"
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Unit</label>
            <input name="unit" placeholder="glasses, minutes…"
                   value="{{ old('unit', $habit?->unit) }}"
                   class="w-full px-3 py-2 border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Goal</label>
            <select name="target_type" class="w-full px-3 py-2 border border-slate-300 rounded-lg">
                @foreach([
                    'at_least' => 'At least',
                    'less_than' => 'Less than',
                    'exactly' => 'Exactly',
                    'any' => 'Any value',
                ] as $val => $label)
                    <option value="{{ $val }}" @selected(old('target_type', $habit?->target_type ?? 'at_least') === $val)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Frequency -->
    <div class="md:col-span-2 border-t border-slate-200 pt-4">
        <label class="block text-sm font-medium mb-2">Frequency</label>
        <select name="frequency" data-freq class="w-full px-3 py-2 border border-slate-300 rounded-lg mb-3">
            @foreach([
                'daily' => 'Every day',
                'specific_days' => 'Specific days of the week',
                'x_per_week' => 'Number of times per week',
                'x_per_month' => 'Number of times per month',
                'every_x_days' => 'Every X days',
            ] as $val => $label)
                <option value="{{ $val }}" @selected(old('frequency', $habit?->frequency ?? 'daily') === $val)>{{ $label }}</option>
            @endforeach
        </select>

        <div data-freq-days class="{{ old('frequency', $habit?->frequency ?? 'daily') === 'specific_days' ? '' : 'hidden' }}">
            <div class="text-xs text-slate-500 mb-2">Pick the days</div>
            <div class="flex gap-1 flex-wrap">
                @foreach($weekdays as $num => $name)
                    @php $checked = in_array($num, old('frequency_days', $habit?->frequency_days ?? [])); @endphp
                    <label class="cursor-pointer">
                        <input type="checkbox" name="frequency_days[]" value="{{ $num }}" class="peer sr-only" @checked($checked)>
                        <span class="block px-3 py-2 border border-slate-200 rounded-lg text-sm peer-checked:bg-brand-600 peer-checked:text-white peer-checked:border-brand-600">{{ $name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div data-freq-count class="{{ in_array(old('frequency', $habit?->frequency ?? 'daily'), ['x_per_week', 'x_per_month']) ? '' : 'hidden' }}">
            <label class="block text-xs text-slate-500 mb-1">Times</label>
            <input name="frequency_count" type="number" min="1"
                   value="{{ old('frequency_count', $habit?->frequency_count ?? 3) }}"
                   class="w-32 px-3 py-2 border border-slate-300 rounded-lg">
        </div>

        <div data-freq-interval class="{{ old('frequency', $habit?->frequency ?? 'daily') === 'every_x_days' ? '' : 'hidden' }}">
            <label class="block text-xs text-slate-500 mb-1">Every X days</label>
            <input name="frequency_interval" type="number" min="1"
                   value="{{ old('frequency_interval', $habit?->frequency_interval ?? 2) }}"
                   class="w-32 px-3 py-2 border border-slate-300 rounded-lg">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Start date *</label>
        <input name="start_date" type="date" required
               value="{{ old('start_date', ($habit?->start_date ?? now())->toDateString()) }}"
               class="w-full px-3 py-2 border border-slate-300 rounded-lg">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">End date</label>
        <input name="end_date" type="date"
               value="{{ old('end_date', $habit?->end_date?->toDateString()) }}"
               class="w-full px-3 py-2 border border-slate-300 rounded-lg">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Reminder time</label>
        <input name="reminder_time" type="time"
               value="{{ old('reminder_time', $habit?->reminder_time ? \Carbon\Carbon::parse($habit->reminder_time)->format('H:i') : '') }}"
               class="w-full px-3 py-2 border border-slate-300 rounded-lg">
    </div>
</div>

@push('scripts')
<script>
(function () {
    const radios = document.querySelectorAll('[data-type-radio]');
    const numericFields = document.querySelector('[data-numeric-fields]');
    const onTypeChange = () => {
        const v = document.querySelector('[data-type-radio]:checked')?.value;
        if (v === 'numeric' || v === 'timer') numericFields.classList.remove('hidden');
        else numericFields.classList.add('hidden');
    };
    radios.forEach(r => r.addEventListener('change', onTypeChange));

    const freq = document.querySelector('[data-freq]');
    const onFreqChange = () => {
        const v = freq.value;
        document.querySelector('[data-freq-days]').classList.toggle('hidden', v !== 'specific_days');
        document.querySelector('[data-freq-count]').classList.toggle('hidden', !['x_per_week', 'x_per_month'].includes(v));
        document.querySelector('[data-freq-interval]').classList.toggle('hidden', v !== 'every_x_days');
    };
    freq.addEventListener('change', onFreqChange);
})();
</script>
@endpush
