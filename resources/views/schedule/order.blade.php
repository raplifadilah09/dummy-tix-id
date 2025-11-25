@extends('templates.app')

@section('content')
<div class="container card p-4 my-5">
    <div class="card-body">
        <div class="text-center"><b>RINGKASAN ORDER</b></div>
        <div class="d-flex">
            <img src="{{  asset('storage/' . $ticket['schedule']['movie']['poster']) }}" width="120">
            <div class="ms-4 my-4">
                <b class="text-warning">{{ $ticket['schedule']['cinema']['name'] }}</b>
                <br>
                <b>{{ $ticket['schedule']['movie']['title'] }}</b>
                <table>
                    <tr>
                        <td>genre</td>
                        <td> : </td>
                        <td>{{ $ticket['schedule']['movie']['genre'] }}</td>
                    </tr>
                    <tr>
                        <td>durasi</td>
                        <td> : </td>
                        <td>{{ $ticket['schedule']['movie']['duration'] }}</td>
                    </tr>
                    <tr>
                        <td>sutradara</td>
                        <td> : </td>
                        <td>{{ $ticket['schedule']['movie']['director'] }}</td>
                    </tr>
                    <tr>
                        <td>usia minimaml</td>
                        <td> : </td>
                        <td><span class="badge badge-danger">{{ $ticket['schedule']['movie']['age_rating'] }}</span></td>
                    </tr>
                </table>
            </div>
        </div>

        <hr>
        <b class="text-secondary">NOMOR PEMESANAN : {{ $ticket['id'] }}</b>
        <br><b>Detail pesanan :</b>
        <table>
            <tr>
                <td>{{ $ticket['quantity'] }}ticket</td>
                <td style="padding: 0 20px"></td>
                <td><b>{{ implode(',', $ticket['rows_of_seats']) }} <span class="text-secondary">x{{ $ticket['quantity'] }}</span></b></td>
            </tr>
            <tr>
                <td>harga ticket</td>
                <td style="padding: 0 20px"></td>
                <td><b>Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.') }}</span class="text-secondary">x{{ $ticket['quantity'] }}</b></td>
            </tr>
            <tr>
                <td> biaya layanan</td>
                <td style="padding: 0 20px"></td>
                <td><b>Rp. 4.000 <span class="text-secondary">x{{ $ticket['quantity'] }}</span></b></td>
            </tr>
            </table>
            <b>gunakan promo</b>
            <select id="promo_id" class="form-select" name="promo_id" onchange="selectPromo(this)">
                @if(count($promos) == 0)
                    <option disabled hidden selected>Tidak ada promo aktif saat ini</option>
                    @else
                    <option disabled hidden selected>Pilih promo yang ingin digunakan</option>
                @foreach ($promos as $promo)
                    <option value="{{ $promo['id'] }}">{{ $promo['promo_code'] }} - {{ $promo['type'] == 'percent' ? $promo['discount'] . '%' : 'Rp. ' . number_format($promo['discount'], 0,',', '.') }}</option>
                    </option>
                @endforeach
                @endif
                </selelct>
    </div>
    <input type="hidden" name="ticket_id" value="{{ $ticket['id'] }}" id="ticket_id">
    <div class="w-100 p-2 text-center fixied-bottom" style="background: #112646;
        color: white; cursor: pointer;" onclick="createQR()">
        <i class="fa-solid fa-ticket"></i>BAYAR SEKARANG
    </div>
</div>

@endsection

@push('script')
  <script>
    let promoId = null;
    function selectPromo(element) {
        promoId = element.value;
    }

    function createQR() {
        let data = {
            _token: "{{ csrf_token() }}",
            promo_id: promoId,
            ticket_id: $('#ticket_id').val()
        }

        $.ajax({
            url: "{{ route('tickets.barcode') }}",
            type: "POST",
            data: data,
            success: function(response) {
                const ticketId = response.data.ticket_id;
                window.location.href = `/tickets/${ticketId}/payment`;
            },
            error: function(xhr) {
                alert("Terjadi kesalahan saat mengrim data.");
                console.error(xhr.responseText);
            }
        });
    }
  </script>
@endpush
