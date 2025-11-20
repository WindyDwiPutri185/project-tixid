@extends('templates.app')

@section('content')
    <div class="container card my-5 p-5" style="margin-bottom:20% !important">
        <div class="card-body">
            <div>
                <b>{{ $schedule['cinema']['name'] }}</b><br>
                <b>{{ now()->format('d F, Y') }} || {{ $schedule['hours'] [0]  }}</b>
            </div>

            <div class="alert my-2 alert-secondary">
                <i class="fa-solid fa-info text-danger me-3"></i>
                Anak berusia 2 tahun ke atas wajib membeli tiket.
            </div>

            <div class="d-flex justify-content-center mt-3">
                <div class="row w-75">

                    <div class="col-4 d-flex align-items-center gap-2">
                        <div style="width:20px; height:20px; background:#112646"></div>
                        <span>Kursi Tersedia</span>
                    </div>

                    <div class="col-4 d-flex align-items-center gap-2">
                        <div style="width:20px; height:20px; background:#eaeaea"></div>
                        <span>Kursi Terjual</span>
                    </div>

                    <div class="col-4 d-flex align-items-center gap-2">
                        <div style="width:20px; height:20px; background:blue"></div>
                        <span>Kursi Dipilih</span>
                    </div>
                </div>
            </div>
            @php
                // membuat data A-H untuk berisi kursi
                $row = range('A', 'H');
                // membuat data 1-18 untuk nomor kursi
                $col = range(1, 18);
            @endphp
            {{-- looping berisi A-H --}}
            @foreach ($row as $baris)
                <div class="d-flex justify-content-center">
                    {{-- looping angka kursi --}}
                    @foreach ($col as $nomorKursi)
                        {{-- jika kursi nomo 7 kasi space untuk jalan kursi --}}
                        @if ($nomorKursi == 7)
                            <div style="width: 45px;"></div>
                        @endif
                        @php
                            $seat = $baris . "-" . $nomorKursi
                        @endphp
                        {{-- in_array() : mencaru item didalam array versi php, klo di js, dengan indexOf --}}
                        @if (in_array($seat, $seatsFormat))
                            <div style="background: #eaeaea; color: black; text-align: center; padding-top: 10px; width: 45px; height: 45px; border-radius: 10px; margin: 10px 3px; cursor:pointer">
                            {{ $baris }}-{{ $nomorKursi }}
                            </div>
                        @else
                            <div style="background: #112646; color: white; text-align: center; padding-top: 10px; width: 45px; height: 45px; border-radius: 10px; margin: 10px 3px; cursor:pointer"
                            onclick="selectedSeats('{{ $schedule->price }}', '{{ $baris }}', '{{ $nomorKursi }}', this)">
                            {{ $baris }}-{{ $nomorKursi }}
                            </div>
                        @endif

                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
    <div class="fixed-bottom w-100 bg-light text-center p-4">
        <b class="text-center">LAYAR BIOSKOP</b>
        <div class="row mt-4" style="border: 1px solid #eaeaea">
            <div class="col-6 p-4 text-center" style="border: 1px solid #eaeaea">
                <h5>Total Harga</h5>
                <h5 id="totalPrice">Rp. --</h5>
            </div>
            <div class="col-6 p-4 text-center" style="border: 1px solid #eaeaea">
                <h5>Total Duduk</h5>
                <h5 id="seats">belum dipilih</h5>
            </div>
        </div>
        {{-- input hidden yg di sembunyikan hanya untuk menyimpan nilai yg diperlukan JS untuk proses tambah data ticket
        in --}}
        <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}">
        <input type="hidden" name="schedule_id" id="schedule_id" value="{{ $schedule->id }}">
        <input type="hidden" name="hours" id="hours" value="{{ $hour }}">
        <div class="text-center p-2 w-100" style="cursor: pointer" id="btnOrder">
            <b>RINGKASAN ORDER</b>
        </div>
    </div>
@endsection
@push('script')
    <script>
        // menyimpan data kursi yg dipilih
        let seats = [];
        let totalPrice = 0;

        function selectedSeats(price, baris, nomorKursi, element) {
            // buat A-1
            let seat = baris + "-" + nomorKursi;
            // cek apakah kursi ini adalah dipilih sebelumnya, cek dari apakah ada di array seats diatas atau engga jika ada kembalikan index nya (indexOf)
            let indexSeat = seats.indexOf(seat);
            // jika tidak ada berarti kursi baru dipilih. kalau gaada index nya -1
            if (indexSeat == -1) {
                // kalau gaada kasi warna biru terang dan simpan data kurso le array di atas
                element.style.background = "blue";
                seats.push(seat);
            } else {
                // jika ada, berarti ini klik dua kali di kursi tsb. kembalikan warna ke biru tua dan hapus item dari array
                element.style.background = "#112646";
                seats.splice(indexSeat, 1);
            }

            let totalPriceElement = document.querySelector('#totalPrice');
            let seatsElement = document.querySelector('#seats');
            // hitung harga dari parameter dikasi jumlah kursi yg dipilih
            totalPrice = price * (seats.length); // length : menghitung jumlah item array
            // siapan harga di element HTML
            totalPriceElement.innerText = "Rp. " + totalPrice;
            // joint(',') : mengubah array menjadi sgring dipisahkan dengan tanda tertentu
            seatsElement.innerText = seats.join(",")

            let btnOreder = document.querySelector("#btnOrder");
            // seats array isinya lebih daro sama dengan satu, aktifin btn order
            if (seats.length >= 1) {
                btnOreder.style.background = '#112645';
                btnOreder.style.color = 'white';
                // buat agar ketika di klik mengarah ke proses createTicket
                btnOreder.onclick = createTicket;
            } else {
                btnOreder.style.background = '';
                btnOreder.style.color = '';
                btnOreder.onclick = null;
            }
        }

        function createTicket() {
            // AJAK (asynchronus javascript and XML) : proses mengambil/menambahkan dari data/ke database. hanya bisa digunakan melalui JQuery (library yg penulisannya berupa javascript modern, gaya penulisan lebih singkat, $())
            $.ajax({
                url: "{{ route('tickets.store') }}", // route untuk proses data
                method: "POST", // http method sesuai url
                data: {
                    // data yg mau dikirim ke route (kali di html, input from)
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(), // value= "" dr input id="user_id"
                    schedule_id: $("#schedule_id").val(),
                    hours: $("#hours").val(),
                    quantity: seats.length, // jumlah item array seats
                    total_price: totalPrice,
                    rows_of_seats: seats,
                    // fillable : value
                },
                success:function(response) { // kalau berhasil, mau ngapain. data hasil disimpen di (response)
                    // console.log(response)
                    // redirect JS : window.location.href
                    // respone : message & data
                    let ticketId = response.data.id;
                    window.location.href =`/tickets/${ticketId}/order`;
                },
                error: function(message) { // kalau diservasinya ada error mau ngapain
                    alert("Terjadi kesalahan kesika membuat data tiket!");
                }
            })
        }
    </script>
@endpush
