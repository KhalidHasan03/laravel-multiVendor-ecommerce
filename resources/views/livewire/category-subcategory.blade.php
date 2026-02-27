    <div class="row">
        <!-- Category Select -->

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold" for="category_id"> Select a Category for your Product.</label>

            <select class="form-control mb-2" name="category_id" wire:model.live="selectedCategory">
                <option value="">— Select Category —</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Subcategory Select -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold" for="subcategory_id"> Select Sub-Category for your Product.</label>

            <select class="form-control mb-2" name="subcategory_id">
                <option value="">— Select Sub Category —</option>
                @foreach($subcategories as $subcategory)
                    <option value="{{ $subcategory->id }}">
                        {{ $subcategory->subcategory_name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>