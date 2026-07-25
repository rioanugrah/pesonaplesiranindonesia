<div class="mb-3 row" id="repeater_trip_faq">
    <label for="" class="col-2 col-form-label">Trip Faq</label>
    <div class="col-10">
        <div data-repeater-list="trip_faq">
            @foreach (json_decode($trip->trip_faq) as $item)
            <div data-repeater-item>
                <div class="row">
                    <div class="col-md-10">
                        <div class="mb-3">
                            <input type="text" name="title" class="form-control" value="{{ $item->title }}" placeholder="Title">
                        </div>
                        <div class="mb-3">
                            <textarea name="description" class="form-control" id="" cols="30" rows="5" placeholder="Description">{{ $item->description }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <button type="button" data-repeater-delete class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-success" data-repeater-create>Tambah Baru</button>
    </div>
</div>
