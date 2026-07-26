{{-- <div class="row">
    @foreach ($schedules as $schedule)
    <div class="col-md-12">
        <div class="mb-3">
            <label for="">Tanggal Keberangkatan</label>
            <input type="date" name="trip_date" class="form-control" value="{{ $schedule->trip_date }}" id="">
        </div>
    </div>
    @endforeach
</div> --}}
<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Keberangkatan</th>
            <th>Waktu Berangkat</th>
            <th>Harga Trip</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($schedules as $key => $schedule)
        <tr>
            <td>{{ $key+1 }}</td>
            <td>
                <input type="date" name="trip_date[]" class="form-control" value="{{ $schedule->trip_date }}" readonly id="">
            </td>
            <td>
                @foreach (json_decode($schedule->trip_time) as $key_trip_time => $trip_time)
                    <input type="time" name="trip_time[{{ $key_trip_time }}][]" class="form-control" value="{{ $trip_time }}" id="">
                @endforeach
            </td>
            <td>
                <div class="mb-3">
                    <label for="">Adult</label>
                    <input type="number" name="adult[]" class="form-control" value="{{ json_decode($schedule->trip_prices)->prices->adult }}" placeholder="Price Adult" id="">
                </div>
                <div class="mb-3">
                    <label for="">Child</label>
                    <input type="number" name="children[]" class="form-control" value="{{ json_decode($schedule->trip_prices)->prices->children }}" placeholder="Price Child" id="">
                </div>
            </td>
            <td>
                <select name="is_active[]" class="form-control" id="">
                    <option value="">-- Pilih Status --</option>
                    <option value="Y" {{ $schedule->is_active == 'Y' ? 'selected' : null }}>Aktif</option>
                    <option value="T" {{ $schedule->is_active == 'T' ? 'selected' : null }}>Tidak Aktif</option>
                </select>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>