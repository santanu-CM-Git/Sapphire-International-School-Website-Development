{{-- Dynamic Tabs Section --}}
<div class="mb-3">
    <label>Tabs</label>
    <div id="tabs-wrapper">
        @php
            $tabs = $page->content[$parametar]['tabs'] ?? [];
        @endphp

        @forelse($tabs as $i => $tab)
            <div class="tab-item border p-3 mb-3">
                <h5>Tab {{ $i+1 }}</h5>

                <div class="mb-2">
                    <label>Tab Name</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[tabs][{{ $i }}][name]"
                           value="{{ $tab['name'] ?? '' }}">
                </div>

                <div class="mb-2">
                    <label>Tab Title</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[tabs][{{ $i }}][title]"
                           value="{{ $tab['title'] ?? '' }}">
                </div>

                <div class="mb-2">
                    <label>Leader Image</label>
                    <input type="file" class="form-control"
                           name="{{ $parametar }}[tabs][{{ $i }}][image]">
                    @if(!empty($tab['image']))
                        <img src="{{ asset('storage/' . $tab['image']) }}" alt="leader" style="max-width:100px; margin-top:5px;">
                    @endif
                </div>

                <div class="mb-2">
                    <label>Leader Name</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[tabs][{{ $i }}][leader_name]"
                           value="{{ $tab['leader_name'] ?? '' }}">
                </div>

                <div class="mb-2">
                    <label>Leader Position</label>
                    <input type="text" class="form-control"
                           name="{{ $parametar }}[tabs][{{ $i }}][leader_position]"
                           value="{{ $tab['leader_position'] ?? '' }}">
                </div>

                <div class="mb-2">
                    <label>Description</label>
                    <textarea class="form-control"
                              name="{{ $parametar }}[tabs][{{ $i }}][description]">{{ $tab['description'] ?? '' }}</textarea>
                </div>

                <div class="mb-2">
                    <label>Bottom Description</label>
                    <textarea class="form-control"
                              name="{{ $parametar }}[tabs][{{ $i }}][description_2]">{{ $tab['description_2'] ?? '' }}</textarea>
                </div>

                <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
            </div>
        @empty


        @endforelse
    </div>
    <button type="button" class="btn btn-primary btn-sm" id="add-tab">+ Add Tab</button>
</div>

{{-- JS --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let tabIndex = {{ isset($tabs) ? count($tabs) : 0 }};

    document.getElementById('add-tab').addEventListener('click', function () {
        let wrapper = document.getElementById('tabs-wrapper');
        let div = document.createElement('div');
        div.classList.add('tab-item', 'border', 'p-3', 'mb-3');
        div.innerHTML = `
            <h5>Tab ${tabIndex+1}</h5>
            <div class="mb-2">
                <label>Tab Name</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][name]">
            </div>
            <div class="mb-2">
                <label>Tab Title</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][title]">
            </div>
            <div class="mb-2">
                <label>Leader Image</label>
                <input type="file" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][image]">
            </div>
            <div class="mb-2">
                <label>Leader Name</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][leader_name]">
            </div>
            <div class="mb-2">
                <label>Leader Position</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][leader_position]">
            </div>
            <div class="mb-2">
                <label>Description</label>
                <textarea class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][description]"></textarea>
            </div>
            <div class="mb-2">
                <label>Bottom Description</label>
                <textarea class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][description_2]"></textarea>
            </div>
            <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
        `;
        wrapper.appendChild(div);
        tabIndex++;
    });

    document.getElementById('tabs-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-tab')) {
            const tab = e.target.closest('.tab-item');
            if (!tab) return;
            const tIndex = Array.from(tab.parentNode.children).indexOf(tab);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][remove]";
            hidden.value = '1';
            tab.appendChild(hidden);
            tab.style.display = 'none';
        }
    });
});
</script>

