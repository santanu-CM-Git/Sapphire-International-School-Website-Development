{{-- Curriculum Tabs Section --}}
<div id="curriculum-tabs-wrapper">

    @php
        $tabs = $page->content[$parametar]['tabs'] ?? [];
    @endphp

    @forelse($tabs as $t => $tab)
        <div class="curriculum-tab border p-3 mb-3">
            <h5>Tab {{ $t+1 }}</h5>

            {{-- Tab Title --}}
            <div class="mb-2">
                <label>Tab Title</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[tabs][{{ $t }}][title]"
                       value="{{ $tab['title'] ?? '' }}">
            </div>

            {{-- Tab Subtitle --}}
            <div class="mb-2">
                <label>Tab Subtitle</label>
                <input type="text" class="form-control"
                       name="{{ $parametar }}[tabs][{{ $t }}][subtitle]"
                       value="{{ $tab['subtitle'] ?? '' }}">
            </div>

            {{-- Tab Image --}}
            <div class="mb-2">
                <label>Tab Image</label>
                <input type="file" class="form-control"
                       name="{{ $parametar }}[tabs][{{ $t }}][image]">
                @if(!empty($tab['image']))
                    <div class="mt-2">
                        <img src="{{ asset('storage/'.$tab['image']) }}" style="max-width:200px;">
                    </div>
                @endif
            </div>

            <hr>
            <h6>Tab Content Blocks</h6>
            <div class="tab-contents-wrapper">
                @php $contents = $tab['contents'] ?? []; @endphp

                @forelse($contents as $c => $content)
                    <div class="tab-content-item border p-2 mb-2" data-content="{{ $c }}">
                        {{-- Heading --}}
                        <div class="mb-2">
                            <label>Heading</label>
                            <input type="text" class="form-control"
                                   name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][heading]"
                                   value="{{ $content['heading'] ?? '' }}">
                        </div>

                        {{-- Heading Icon --}}
                        <div class="mb-2">
                            <label>Heading Icon</label>
                            <input type="file" class="form-control"
                                   name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][icon]">
                            @if(!empty($content['icon']))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$content['icon']) }}" style="max-width:50px;">
                                </div>
                            @endif
                        </div>

                        <h6>Sub Content Items</h6>
                        <div class="sub-contents-wrapper">
                            @php $subs = $content['subcontents'] ?? []; @endphp

                            @forelse($subs as $s => $sub)
                                <div class="sub-content-item border p-2 mb-2">
                                    <div class="mb-1">
                                        <label>Sub Heading</label>
                                        <input type="text" class="form-control"
                                               name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][subcontents][{{ $s }}][heading]"
                                               value="{{ $sub['heading'] ?? '' }}">
                                    </div>
                                    <div class="mb-1">
                                        <label>Sub Text</label>
                                        <textarea class="form-control"
                                                  name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][subcontents][{{ $s }}][text]">{{ $sub['text'] ?? '' }}</textarea>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-sub">Remove Sub</button>
                                </div>
                            @empty
                                {{-- Default empty sub --}}
                                <div class="sub-content-item border p-2 mb-2">
                                    <div class="mb-1">
                                        <label>Sub Heading</label>
                                        <input type="text" class="form-control"
                                               name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][subcontents][0][heading]">
                                    </div>
                                    <div class="mb-1">
                                        <label>Sub Text</label>
                                        <textarea class="form-control"
                                                  name="{{ $parametar }}[tabs][{{ $t }}][contents][{{ $c }}][subcontents][0][text]"></textarea>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm remove-sub">Remove Sub</button>
                                </div>
                            @endforelse
                        </div>

                        <button type="button" class="btn btn-primary btn-sm add-sub">+ Add Sub Content</button>
                        <button type="button" class="btn btn-danger btn-sm remove-content">Remove Block</button>
                    </div>
                @empty
                    {{-- Default empty content block --}}
                    <div class="tab-content-item border p-2 mb-2" data-content="0">
                        <div class="mb-2">
                            <label>Heading</label>
                            <input type="text" class="form-control"
                                   name="{{ $parametar }}[tabs][{{ $t }}][contents][0][heading]">
                        </div>
                        <div class="mb-2">
                            <label>Heading Icon</label>
                            <input type="file" class="form-control"
                                   name="{{ $parametar }}[tabs][{{ $t }}][contents][0][icon]">
                        </div>

                        <h6>Sub Content Items</h6>
                        <div class="sub-contents-wrapper">
                            <div class="sub-content-item border p-2 mb-2">
                                <div class="mb-1">
                                    <label>Sub Heading</label>
                                    <input type="text" class="form-control"
                                           name="{{ $parametar }}[tabs][{{ $t }}][contents][0][subcontents][0][heading]">
                                </div>
                                <div class="mb-1">
                                    <label>Sub Text</label>
                                    <textarea class="form-control"
                                              name="{{ $parametar }}[tabs][{{ $t }}][contents][0][subcontents][0][text]"></textarea>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm remove-sub">Remove Sub</button>
                            </div>
                        </div>

                        <button type="button" class="btn btn-primary btn-sm add-sub">+ Add Sub Content</button>
                        <button type="button" class="btn btn-danger btn-sm remove-content">Remove Block</button>
                    </div>
                @endforelse
            </div>

            <button type="button" class="btn btn-success btn-sm add-content">+ Add Content Block</button>
            <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
        </div>
    @empty
        {{-- Default empty Tab --}}
        <div class="curriculum-tab border p-3 mb-3">
            <h5>Tab 1</h5>
            <div class="mb-2">
                <label>Tab Title</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][0][title]">
            </div>
            <div class="mb-2">
                <label>Tab Subtitle</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][0][subtitle]">
            </div>
            <div class="mb-2">
                <label>Tab Image</label>
                <input type="file" class="form-control" name="{{ $parametar }}[tabs][0][image]">
            </div>

            <hr>
            <h6>Tab Content Blocks</h6>
            <div class="tab-contents-wrapper">
                <div class="tab-content-item border p-2 mb-2" data-content="0">
                    <div class="mb-2">
                        <label>Heading</label>
                        <input type="text" class="form-control"
                               name="{{ $parametar }}[tabs][0][contents][0][heading]">
                    </div>
                    <div class="mb-2">
                        <label>Heading Icon</label>
                        <input type="file" class="form-control"
                               name="{{ $parametar }}[tabs][0][contents][0][icon]">
                    </div>

                    <h6>Sub Content Items</h6>
                    <div class="sub-contents-wrapper">
                        <div class="sub-content-item border p-2 mb-2">
                            <div class="mb-1">
                                <label>Sub Heading</label>
                                <input type="text" class="form-control"
                                       name="{{ $parametar }}[tabs][0][contents][0][subcontents][0][heading]">
                            </div>
                            <div class="mb-1">
                                <label>Sub Text</label>
                                <textarea class="form-control"
                                          name="{{ $parametar }}[tabs][0][contents][0][subcontents][0][text]"></textarea>
                            </div>
                            <button type="button" class="btn btn-danger btn-sm remove-sub">Remove Sub</button>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm add-sub">+ Add Sub Content</button>
                    <button type="button" class="btn btn-danger btn-sm remove-content">Remove Block</button>
                </div>
            </div>

            <button type="button" class="btn btn-success btn-sm add-content">+ Add Content Block</button>
            <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
        </div>
    @endforelse
</div>

<button type="button" class="btn btn-primary btn-sm" id="add-tab">+ Add Tab</button>

{{-- JS --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let tabIndex = {{ count($tabs) ?: 1 }};

    // Add new tab
    document.getElementById('add-tab').addEventListener('click', function () {
        let wrapper = document.getElementById('curriculum-tabs-wrapper');
        let div = document.createElement('div');
        div.classList.add('curriculum-tab','border','p-3','mb-3');
        div.innerHTML = `
            <h5>Tab ${tabIndex+1}</h5>
            <div class="mb-2">
                <label>Tab Title</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][title]">
            </div>
            <div class="mb-2">
                <label>Tab Subtitle</label>
                <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][subtitle]">
            </div>
            <div class="mb-2">
                <label>Tab Image</label>
                <input type="file" class="form-control" name="{{ $parametar }}[tabs][${tabIndex}][image]">
            </div>

            <hr>
            <h6>Tab Content Blocks</h6>
            <div class="tab-contents-wrapper"></div>

            <button type="button" class="btn btn-success btn-sm add-content">+ Add Content Block</button>
            <button type="button" class="btn btn-danger btn-sm remove-tab">Remove Tab</button>
        `;
        wrapper.appendChild(div);
        tabIndex++;
    });

    // Event delegation
    document.getElementById('curriculum-tabs-wrapper').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-tab')) {
            const tab = e.target.closest('.curriculum-tab');
            if (!tab) return;
            const tIndex = Array.from(document.querySelectorAll('.curriculum-tab')).indexOf(tab);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][remove]";
            hidden.value = '1';
            tab.appendChild(hidden);
            tab.style.display = 'none';
        }

        if (e.target.classList.contains('remove-content')) {
            const content = e.target.closest('.tab-content-item');
            if (!content) return;
            const tab = e.target.closest('.curriculum-tab');
            const tIndex = Array.from(document.querySelectorAll('.curriculum-tab')).indexOf(tab);
            const cIndex = Array.from(tab.querySelectorAll('.tab-content-item')).indexOf(content);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][contents]["+cIndex+"][remove]";
            hidden.value = '1';
            content.appendChild(hidden);
            content.style.display = 'none';
        }

        if (e.target.classList.contains('remove-sub')) {
            const sub = e.target.closest('.sub-content-item');
            if (!sub) return;
            const tab = e.target.closest('.curriculum-tab');
            const content = e.target.closest('.tab-content-item');
            const tIndex = Array.from(document.querySelectorAll('.curriculum-tab')).indexOf(tab);
            const cIndex = Array.from(tab.querySelectorAll('.tab-content-item')).indexOf(content);
            const sIndex = Array.from(content.querySelectorAll('.sub-content-item')).indexOf(sub);
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[tabs]["+tIndex+"][contents]["+cIndex+"][subcontents]["+sIndex+"][remove]";
            hidden.value = '1';
            sub.appendChild(hidden);
            sub.style.display = 'none';
        }

        if (e.target.classList.contains('add-content')) {
            let tab = e.target.closest('.curriculum-tab');
            let contentsWrapper = tab.querySelector('.tab-contents-wrapper');
            let contentIndex = contentsWrapper.querySelectorAll('.tab-content-item').length;
            let tabPos = Array.from(document.querySelectorAll('.curriculum-tab')).indexOf(tab);

            let contentDiv = document.createElement('div');
            contentDiv.classList.add('tab-content-item','border','p-2','mb-2');
            contentDiv.dataset.content = contentIndex;
            contentDiv.innerHTML = `
                <div class="mb-2">
                    <label>Heading</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabPos}][contents][${contentIndex}][heading]">
                </div>
                <div class="mb-2">
                    <label>Heading Icon</label>
                    <input type="file" class="form-control" name="{{ $parametar }}[tabs][${tabPos}][contents][${contentIndex}][icon]">
                </div>

                <h6>Sub Content Items</h6>
                <div class="sub-contents-wrapper"></div>
                <button type="button" class="btn btn-primary btn-sm add-sub">+ Add Sub Content</button>
                <button type="button" class="btn btn-danger btn-sm remove-content">Remove Block</button>
            `;
            contentsWrapper.appendChild(contentDiv);
        }

        if (e.target.classList.contains('add-sub')) {
            let contentItem = e.target.closest('.tab-content-item');
            let subWrapper = contentItem.querySelector('.sub-contents-wrapper');
            let subIndex = subWrapper.querySelectorAll('.sub-content-item').length;
            let tabPos = Array.from(document.querySelectorAll('.curriculum-tab')).indexOf(e.target.closest('.curriculum-tab'));
            let contentPos = Array.from(e.target.closest('.tab-contents-wrapper').querySelectorAll('.tab-content-item')).indexOf(contentItem);

            let subDiv = document.createElement('div');
            subDiv.classList.add('sub-content-item','border','p-2','mb-2');
            subDiv.innerHTML = `
                <div class="mb-1">
                    <label>Sub Heading</label>
                    <input type="text" class="form-control" name="{{ $parametar }}[tabs][${tabPos}][contents][${contentPos}][subcontents][${subIndex}][heading]">
                </div>
                <div class="mb-1">
                    <label>Sub Text</label>
                    <textarea class="form-control" name="{{ $parametar }}[tabs][${tabPos}][contents][${contentPos}][subcontents][${subIndex}][text]"></textarea>
                </div>
                <button type="button" class="btn btn-danger btn-sm remove-sub">Remove Sub</button>
            `;
            subWrapper.appendChild(subDiv);
        }
    });
});
</script>