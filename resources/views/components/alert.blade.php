@if(session('success'))
    <div id="alert-success" class="mb-6 flex items-center justify-between p-4 text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-xl shadow-sm transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <p class="font-medium text-sm">{{ session('success') }}</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('alert-success').remove()" class="text-emerald-500 hover:text-emerald-700 p-1 text-sm">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if(session('error'))
    <div id="alert-error" class="mb-6 flex items-center justify-between p-4 text-rose-800 bg-rose-50 border border-rose-200 rounded-xl shadow-sm transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                <i class="fa-solid fa-circle-exclamation"></i>
            </div>
            <div>
                <p class="font-medium text-sm">{{ session('error') }}</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('alert-error').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-sm">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if(session('warning'))
    <div id="alert-warning" class="mb-6 flex items-center justify-between p-4 text-amber-800 bg-amber-50 border border-amber-200 rounded-xl shadow-sm transition-all duration-300">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <p class="font-medium text-sm">{{ session('warning') }}</p>
            </div>
        </div>
        <button type="button" onclick="document.getElementById('alert-warning').remove()" class="text-amber-500 hover:text-amber-700 p-1 text-sm">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
@endif

@if($errors->any())
    <div id="alert-errors" class="mb-6 p-4 text-rose-800 bg-rose-50 border border-rose-200 rounded-xl shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <p class="font-semibold text-sm">Terdapat beberapa kesalahan pengisian form:</p>
            </div>
            <button type="button" onclick="document.getElementById('alert-errors').remove()" class="text-rose-500 hover:text-rose-700 p-1 text-sm">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <ul class="list-disc list-inside text-xs space-y-1 ml-11 text-rose-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
