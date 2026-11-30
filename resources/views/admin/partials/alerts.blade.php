@if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 p-4 rounded-xl text-sm font-semibold">
i class="fa-solid fa-circle-check mr-2">
</i>{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
b>Periksa kembali data:</b>
ul class="list-disc pl-5 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
            @endif
