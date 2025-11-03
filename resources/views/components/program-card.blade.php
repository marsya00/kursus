<div class="flex justify-center">
  <div class="relative bg-white border border-red-100 rounded-2xl shadow-md hover:shadow-xl transition-transform transform hover:-translate-y-1 duration-300 overflow-hidden w-full max-w-sm">
    <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-red-600 via-red-400 to-yellow-400"></div>
    <div class="p-6 flex flex-col justify-between h-full text-center">
      <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-3">{{ $program->nama }}</h3>
        <div class="text-sm text-gray-700 space-y-2">
          <p>
            <strong class="text-red-700">Biaya Registrasi:</strong><br>
            Rp {{ number_format($program->harga_registrasi, 0, ',', '.') }}
          </p>
          <p>
            <strong class="text-red-700">Langganan Bulanan:</strong><br>
            <span class="text-2xl font-bold text-red-600">
              Rp {{ number_format($program->harga_langganan_bulanan, 0, ',', '.') }}
            </span>
          </p>

          @if($program->bundles->count() > 0)
            <p>
              <strong class="text-red-700">Paket Langganan:</strong><br>
              @foreach($program->bundles as $bundle)
                <span>{{ $bundle->durasi_bulan }} bulan: Rp {{ number_format($bundle->pivot->harga_bundle, 0, ',', '.') }}</span><br>
              @endforeach
            </p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
