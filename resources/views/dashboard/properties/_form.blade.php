@php
    $inputClass = 'w-full bg-white rounded-pill px-4 py-2.5 text-sm border border-hairline focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent';
    // Formata valores do banco (450000.00) para exibição BR (450.000,00)
    $money = fn ($v) => ($v === null || $v === '') ? '' : number_format((float) $v, 2, ',', '.');
    $decimal = fn ($v) => ($v === null || $v === '') ? '' : rtrim(rtrim(number_format((float) $v, 2, ',', ''), '0'), ',');
@endphp

@if ($errors->any())
    <div class="mb-4 rounded-xl border border-semantic-down/30 bg-semantic-down/5 p-4 text-sm text-semantic-down">
        <p class="font-semibold mb-1">Corrija os campos abaixo:</p>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-medium text-ink">Título *</label>
        <input type="text" name="title" required maxlength="255" value="{{ old('title', $property->title ?? '') }}"
               placeholder="Ex.: Casa com 3 quartos no Centro" class="{{ $inputClass }}">
        @error('title') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Status</label>
        <select name="status" class="{{ $inputClass }}">
            <option value="active" {{ old('status', $property->status ?? 'active') === 'active' ? 'selected' : '' }}>Ativo</option>
            <option value="inactive" {{ old('status', $property->status ?? '') === 'inactive' ? 'selected' : '' }}>Inativo</option>
            <option value="sold" {{ old('status', $property->status ?? '') === 'sold' ? 'selected' : '' }}>Vendido</option>
        </select>
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Preço de venda (R$)</label>
        <input type="text" name="price" inputmode="numeric" data-mask="money" placeholder="0,00"
               value="{{ old('price', $money($property->price ?? null)) }}" class="{{ $inputClass }}">
        @error('price') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Preço de aluguel (R$/mês)</label>
        <input type="text" name="price_rent" inputmode="numeric" data-mask="money" placeholder="0,00"
               value="{{ old('price_rent', $money($property->price_rent ?? null)) }}" class="{{ $inputClass }}">
        @error('price_rent') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label class="text-sm font-medium text-ink">Descrição</label>
        <textarea name="description" rows="3" maxlength="5000" class="w-full bg-white rounded-xl px-4 py-2.5 text-sm border border-hairline focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">{{ old('description', $property->description ?? '') }}</textarea>
        <span class="text-muted text-xs mt-1 inline-block">
            <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Gerar descrição com IA — em breve
        </span>
    </div>
</div>

<hr class="border-hairline my-6">

<h3 class="font-semibold text-ink text-lg mb-4">📍 Endereço</h3>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="text-sm font-medium text-ink">Rua e número</label>
        <input type="text" name="street" maxlength="255" value="{{ old('street', $property->street ?? '') }}"
               placeholder="Ex.: Rua Aarão Reis, 1000" class="{{ $inputClass }}">
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Bairro</label>
        <input type="text" name="neighborhood" maxlength="255" value="{{ old('neighborhood', $property->neighborhood ?? '') }}"
               class="{{ $inputClass }}">
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Cidade</label>
        <input type="text" name="city" maxlength="255" value="{{ old('city', $property->city ?? '') }}"
               class="{{ $inputClass }}">
    </div>
    <div>
        <label class="text-sm font-medium text-ink">UF</label>
        <input type="text" name="state" maxlength="2" data-mask="uf" placeholder="MA"
               value="{{ old('state', $property->state ?? '') }}" class="{{ $inputClass }} uppercase">
        @error('state') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <p class="text-xs text-muted">
            <i class="fa-solid fa-location-dot mr-1"></i>
            Localização no mapa (opcional): no Google Maps, clique com o botão direito no imóvel e copie as coordenadas.
            Pode colar as duas juntas no campo Latitude (ex.: <code>-4.8590, -43.3560</code>).
        </p>
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Latitude</label>
        <input type="text" name="latitude" inputmode="decimal" data-mask="coord" placeholder="-4.8590"
               value="{{ old('latitude', $property->latitude ?? '') }}" class="{{ $inputClass }}">
        @error('latitude') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Longitude</label>
        <input type="text" name="longitude" inputmode="decimal" data-mask="coord" placeholder="-43.3560"
               value="{{ old('longitude', $property->longitude ?? '') }}" class="{{ $inputClass }}">
        @error('longitude') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<hr class="border-hairline my-6">

<h3 class="font-semibold text-ink text-lg mb-4">📐 Características</h3>
<div class="grid grid-cols-2 md:grid-cols-3 gap-4">
    <div>
        <label class="text-sm font-medium text-ink">Quartos</label>
        <input type="text" name="bedrooms" inputmode="numeric" data-mask="int" maxlength="2" placeholder="0"
               value="{{ old('bedrooms', $property->bedrooms ?? '') }}" class="{{ $inputClass }}">
        @error('bedrooms') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="text-sm font-medium text-ink">Banheiros</label>
        <input type="text" name="bathrooms" inputmode="numeric" data-mask="int" maxlength="2" placeholder="0"
               value="{{ old('bathrooms', $property->bathrooms ?? '') }}" class="{{ $inputClass }}">
        @error('bathrooms') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
    <div class="col-span-2 md:col-span-1">
        <label class="text-sm font-medium text-ink">Área (m²)</label>
        <input type="text" name="area_sqmt" inputmode="decimal" data-mask="decimal" placeholder="Ex.: 120,50"
               value="{{ old('area_sqmt', $decimal($property->area_sqmt ?? null)) }}" class="{{ $inputClass }}">
        @error('area_sqmt') <p class="text-sm text-semantic-down mt-1">{{ $message }}</p> @enderror
    </div>
</div>

<hr class="border-hairline my-6">

@php $existingCount = (isset($property) && $property->exists) ? $property->images->count() : 0; @endphp
<h3 class="font-semibold text-ink text-lg mb-4">📸 Fotos</h3>
<div id="photo-upload" data-max="{{ max(0, \App\Http\Requests\PropertyRequest::MAX_IMAGES - $existingCount) }}">
    <label id="photo-drop"
           class="block border-2 border-dashed border-hairline rounded-xl p-8 text-center hover:border-primary transition-soft cursor-pointer">
        <i class="fa-solid fa-cloud-arrow-up text-3xl text-muted-soft mb-2 block"></i>
        <span class="text-sm text-muted">Arraste e solte suas imagens aqui, ou <span class="text-primary font-semibold">clique para selecionar</span></span>
        <span class="block text-xs text-muted-soft mt-1">
            Até {{ \App\Http\Requests\PropertyRequest::MAX_IMAGES }} fotos por imóvel · máx. 4 MB cada · JPG, PNG ou WEBP
            @if($existingCount) · já cadastradas: {{ $existingCount }} @endif
        </span>
        <input type="file" id="photo-input" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only">
    </label>
    <p id="photo-error" class="text-sm text-semantic-down mt-2 hidden"></p>
    @error('images') <p class="text-sm text-semantic-down mt-2">{{ $message }}</p> @enderror
    <div id="photo-preview" class="flex flex-wrap gap-2 mt-3"></div>
</div>

@if($existingCount)
    <div class="mt-4">
        <h4 class="font-medium text-sm text-ink">Fotos cadastradas:</h4>
        <div class="flex flex-wrap gap-2 mt-2">
            @foreach($property->images as $image)
                <div class="relative w-20 h-20 rounded-lg overflow-hidden border border-hairline group" id="existing-image-{{ $image->id }}">
                    <img src="{{ $image->url }}" alt="Foto do imóvel" class="w-full h-full object-cover">
                    <button type="button" title="Remover foto"
                            class="absolute inset-0 bg-black/50 text-white opacity-0 group-hover:opacity-100 focus:opacity-100 transition-soft flex items-center justify-center text-xs"
                            data-delete-url="{{ route('dashboard.properties.images.destroy', [$property, $image]) }}"
                            data-target="existing-image-{{ $image->id }}">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            @endforeach
        </div>
    </div>
@endif

@push('scripts')
<script>
(function () {
    // ---------- Máscaras ----------
    const onlyDigits = (v) => v.replace(/\D/g, '');

    const masks = {
        // 450000 -> 4.500,00 (digita da direita para a esquerda, como em app de banco)
        money(v) {
            const d = onlyDigits(v).replace(/^0+(?=\d)/, '');
            if (!d) return '';
            const cents = d.padStart(3, '0');
            const int = cents.slice(0, -2).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return int + ',' + cents.slice(-2);
        },
        // 02 -> 2
        int(v) {
            const d = onlyDigits(v);
            return d === '' ? '' : String(parseInt(d, 10));
        },
        // aceita vírgula como decimal, no máximo 2 casas
        decimal(v) {
            let s = v.replace(/[^\d,]/g, '');
            const [i, ...rest] = s.split(',');
            return rest.length ? i + ',' + rest.join('').slice(0, 2) : i;
        },
        uf(v) {
            return v.replace(/[^a-zA-Z]/g, '').toUpperCase().slice(0, 2);
        },
        coord(v) {
            return v.replace(',', '.').replace(/[^\d.\-]/g, '');
        },
    };

    document.querySelectorAll('[data-mask]').forEach((input) => {
        const type = input.dataset.mask;

        // Colar "-4.8590, -43.3560" no campo latitude preenche os dois
        if (type === 'coord') {
            input.addEventListener('paste', (e) => {
                const text = (e.clipboardData || window.clipboardData).getData('text');
                const parts = text.match(/-?\d+(?:[.,]\d+)?/g);
                if (parts && parts.length >= 2) {
                    e.preventDefault();
                    document.querySelector('[name="latitude"]').value = parts[0].replace(',', '.');
                    document.querySelector('[name="longitude"]').value = parts[1].replace(',', '.');
                }
            });
        }

        input.addEventListener('input', () => {
            input.value = masks[type](input.value);
        });
        if (input.value) input.value = type === 'money' ? masks.money(input.value) : input.value;
    });

    // ---------- Upload de fotos ----------
    const box = document.getElementById('photo-upload');
    if (box) {
        const input = document.getElementById('photo-input');
        const drop = document.getElementById('photo-drop');
        const preview = document.getElementById('photo-preview');
        const error = document.getElementById('photo-error');
        const allowed = ['image/jpeg', 'image/png', 'image/webp'];
        const maxBytes = 4 * 1024 * 1024;
        let files = [];

        const showError = (msg) => {
            error.textContent = msg;
            error.classList.toggle('hidden', !msg);
        };

        const sync = () => {
            const dt = new DataTransfer();
            files.forEach((f) => dt.items.add(f));
            input.files = dt.files;

            preview.innerHTML = '';
            files.forEach((file, index) => {
                const wrap = document.createElement('div');
                wrap.className = 'relative w-20 h-20 rounded-lg overflow-hidden border border-hairline';
                const img = document.createElement('img');
                img.src = URL.createObjectURL(file);
                img.alt = file.name;
                img.className = 'w-full h-full object-cover';
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.title = 'Remover';
                btn.className = 'absolute top-1 right-1 bg-semantic-down text-white rounded-full w-5 h-5 text-xs flex items-center justify-center';
                btn.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                btn.addEventListener('click', () => {
                    files.splice(index, 1);
                    showError('');
                    sync();
                });
                wrap.append(img, btn);
                preview.append(wrap);
            });
        };

        const add = (list) => {
            const max = parseInt(box.dataset.max, 10);
            const problems = [];
            Array.from(list).forEach((file) => {
                if (!allowed.includes(file.type)) {
                    problems.push(`"${file.name}" não é JPG, PNG ou WEBP.`);
                } else if (file.size > maxBytes) {
                    problems.push(`"${file.name}" tem mais de 4 MB.`);
                } else if (files.length >= max) {
                    problems.push(`Limite de fotos atingido (máx. ${max} ${max === 1 ? 'nova' : 'novas'}).`);
                } else {
                    files.push(file);
                }
            });
            showError([...new Set(problems)].join(' '));
            sync();
        };

        input.addEventListener('change', () => add(input.files));
        ['dragenter', 'dragover'].forEach((ev) => drop.addEventListener(ev, (e) => {
            e.preventDefault();
            drop.classList.add('border-primary');
        }));
        ['dragleave', 'drop'].forEach((ev) => drop.addEventListener(ev, (e) => {
            e.preventDefault();
            drop.classList.remove('border-primary');
        }));
        drop.addEventListener('drop', (e) => add(e.dataTransfer.files));
    }

    // ---------- Remover foto já cadastrada ----------
    document.querySelectorAll('[data-delete-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            if (!confirm('Remover esta foto?')) return;
            const res = await fetch(btn.dataset.deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                },
            });
            if (res.ok) {
                document.getElementById(btn.dataset.target)?.remove();
                const box = document.getElementById('photo-upload');
                if (box) box.dataset.max = String(parseInt(box.dataset.max, 10) + 1);
            } else {
                alert('Não foi possível remover a foto. Tente novamente.');
            }
        });
    });
})();
</script>
@endpush
