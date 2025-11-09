<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment methode') }}
        </h2>
    </x-slot>
    <div class="py-5 px-10 md:px-32 flex gap-4">
        <p class="p-2">Anda diminta untuk melakukan pembayaran.</p>
        <button id="pay-button" class="cursor-pointer bg-teal-400 p-2 text-white rounded-lg hover:text-teal-500">Pay now!</button>
    </div>
    <pre><div id="result-json"><br></div></pre> 
@push('popup')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key={{ env('MIDTRANS_CLIENT_KEY') }}></script>
    <script type="text/javascript">
      document.getElementById('pay-button').onclick = function(){
        // SnapToken acquired from previous step
        snap.pay("{{ $token }}", {
          // Optional
          onSuccess: function(result){
            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
            window.location.href = '/dashboard';
          },
          // Optional
          onPending: function(result){
            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
          },
          // Optional
          onError: function(result){
            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
          }
        });
      };
    </script>
@endpush
</x-app-layout>