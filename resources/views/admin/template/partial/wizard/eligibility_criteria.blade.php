<div class="eligibility-criteria-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Heading --}}
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[heading]"
               value="{{ $page->content[$parametar]['heading'] ?? '' }}">
    </div>

    {{-- Sections (Title + Points) --}}
    <div class="mb-3">
        <label>Sections (Title + Points)</label>
        <div class="eligibility-criteria-sections-repeater">
            @php
                $sections = $page->content[$parametar]['sections'] ?? [];
            @endphp
            @foreach($sections as $sIndex => $section)
                <div class="eligibility-criteria-section-item border p-2 mb-3" data-section-index="{{ $sIndex }}">
                    {{-- Title --}}
                    <input type="text" class="form-control mb-2"
                           name="{{ $parametar }}[sections][{{ $sIndex }}][title]"
                           value="{{ $section['title'] ?? '' }}"
                           placeholder="Enter Section Title">

                    {{-- Points --}}
                    <div class="eligibility-criteria-points-repeater">
                        @php
                            $points = $section['points'] ?? [];
                        @endphp
                        @foreach($points as $pIndex => $point)
                            <div class=" mb-2 eligibility-criteria-point-item" data-point-index="{{ $pIndex }}">
                                <input type="text" class="form-control me-2"
                                       name="{{ $parametar }}[sections][{{ $sIndex }}][points][{{ $pIndex }}]"
                                       value="{{ $point }}"
                                       placeholder="Enter point">
                                <button type="button" class="btn btn-danger remove-eligibility-criteria-point" onclick="window.handleEligibilityPointRemove && window.handleEligibilityPointRemove(this)">Remove</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-primary add-eligibility-criteria-point">Add Point</button>

                    {{-- Remove Section --}}
                    <button type="button" class="btn btn-warning mt-2 remove-eligibility-criteria-section" onclick="window.handleEligibilitySectionRemove && window.handleEligibilitySectionRemove(this)">Remove Section</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-success add-eligibility-criteria-section">Add Section</button>
    </div>

    {{-- Notes --}}
    <div class="mb-3">
        <label>Notes</label>
        <div class="eligibility-criteria-notes-repeater">
            @php
                $notes = $page->content[$parametar]['notes'] ?? [];
            @endphp
            @foreach($notes as $nIndex => $note)
                <div class=" mb-2 eligibility-criteria-note-item">
                    <input type="text" class="form-control me-2"
                              name="{{ $parametar }}[notes][{{ $nIndex }}]" value="{{ $note }}">
                    <button type="button" class="btn btn-danger remove-eligibility-criteria-note" onclick="window.handleEligibilityNoteRemove && window.handleEligibilityNoteRemove(this)">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary add-eligibility-criteria-note">Add Note</button>
    </div>

    {{-- Important Note --}}
    <div class="mb-3">
        <label>Important Note</label>
        <input type="text" class="form-control"
                  name="{{ $parametar }}[important_note]" value="{{ $page->content[$parametar]['important_note'] ?? '' }}">
    </div>
</div>

{{-- Script for Add/Remove functionality --}}
<script>
// Define global helpers first so inline onclick always works
(function(){
    if (!window.handleEligibilitySectionRemove) {
        window.handleEligibilitySectionRemove = function(el){
            const sec = el.closest(".eligibility-criteria-section-item");
            if (!sec) return;
            const sIndex = sec.getAttribute('data-section-index');
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[sections]["+sIndex+"][remove]";
            hidden.value = '1';
            sec.appendChild(hidden);
            sec.style.display = 'none';
        };
    }
    if (!window.handleEligibilityPointRemove) {
        window.handleEligibilityPointRemove = function(el){
            const point = el.closest(".eligibility-criteria-point-item");
            if (!point) return;
            const s = el.closest('.eligibility-criteria-section-item');
            const sIndex = s && s.getAttribute('data-section-index');
            const pIndex = point.getAttribute('data-point-index');
            if (sIndex == null || pIndex == null) return;
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[sections]["+sIndex+"][points_remove]["+pIndex+"]";
            hidden.value = '1';
            point.appendChild(hidden);
            point.style.display = 'none';
        };
    }
    if (!window.handleEligibilityNoteRemove) {
        window.handleEligibilityNoteRemove = function(el){
            const note = el.closest(".eligibility-criteria-note-item");
            if (!note) return;
            const input = note.querySelector('input[name^="{{ $parametar }}[notes]"]');
            if (input) {
                const m = (input.getAttribute('name') || '').match(/\[notes\]\[(\d+)\]/);
                if (m) {
                    const nIndex = m[1];
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = "{{ $parametar }}[notes_remove]["+nIndex+"]";
                    hidden.value = '1';
                    note.appendChild(hidden);
                }
            }
            note.style.display = 'none';
        };
    }
})();

document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.querySelector("#wrapper-{{ $parametar }}");
    if (!wrapper) return;

    // Add Section
    const addSectionBtn = wrapper.querySelector(".add-eligibility-criteria-section");
    if (addSectionBtn) {
        addSectionBtn.addEventListener("click", function () {
            const sIndex = wrapper.querySelectorAll(".eligibility-criteria-section-item").length;
            const newSection = document.createElement("div");
            newSection.classList.add("eligibility-criteria-section-item", "border", "p-2", "mb-3");
            newSection.setAttribute('data-section-index', sIndex);
            newSection.innerHTML = `
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[sections][${sIndex}][title]"
                       placeholder="Enter Section Title">

                <div class="eligibility-criteria-points-repeater"></div>
                <button type="button" class="btn btn-primary add-eligibility-criteria-point">Add Point</button>
                <button type="button" class="btn btn-warning mt-2 remove-eligibility-criteria-section" onclick="window.handleEligibilitySectionRemove && window.handleEligibilitySectionRemove(this)">Remove Section</button>
            `;
            const sectionsWrapper = wrapper.querySelector(".eligibility-criteria-sections-repeater");
            sectionsWrapper && sectionsWrapper.appendChild(newSection);
        });
    }

    // Event delegation inside wrapper
    wrapper.addEventListener("click", function (e) {
        // Remove Section
        if (e.target.classList.contains("remove-eligibility-criteria-section")) {
            const sec = e.target.closest(".eligibility-criteria-section-item");
            if (!sec) return;
            const sIndex = sec.getAttribute('data-section-index');
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[sections]["+sIndex+"][remove]";
            hidden.value = '1';
            sec.appendChild(hidden);
            sec.style.display = 'none';
        }

        // Add Point
        if (e.target.classList.contains("add-eligibility-criteria-point")) {
            const section = e.target.closest(".eligibility-criteria-section-item");
            const repeater = section && section.querySelector(".eligibility-criteria-points-repeater");
            const sIndex = section && section.getAttribute('data-section-index');
            if (!repeater || sIndex == null) return;
            const pIndex = repeater.querySelectorAll(".eligibility-criteria-point-item").length;
            const newPoint = document.createElement("div");
            newPoint.classList.add("", "mb-2", "eligibility-criteria-point-item");
            newPoint.setAttribute('data-point-index', pIndex);
            newPoint.innerHTML = `
                <input type="text" class="form-control me-2"
                       name="{{ $parametar }}[sections][${sIndex}][points][${pIndex}]"
                       placeholder="Enter point">
                <button type="button" class="btn btn-danger remove-eligibility-criteria-point" onclick="window.handleEligibilityPointRemove && window.handleEligibilityPointRemove(this)">Remove</button>
            `;
            repeater.appendChild(newPoint);
        }

        // Remove Point
        if (e.target.classList.contains("remove-eligibility-criteria-point")) {
            const point = e.target.closest(".eligibility-criteria-point-item");
            if (!point) return;
            const s = e.target.closest('.eligibility-criteria-section-item');
            const sIndex = s && s.getAttribute('data-section-index');
            const pIndex = point.getAttribute('data-point-index');
            if (sIndex == null || pIndex == null) return;
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = "{{ $parametar }}[sections]["+sIndex+"][points_remove]["+pIndex+"]";
            hidden.value = '1';
            point.appendChild(hidden);
            point.style.display = 'none';
        }

        // Add Note
        if (e.target.classList.contains("add-eligibility-criteria-note")) {
            const notesWrapper = wrapper.querySelector(".eligibility-criteria-notes-repeater");
            if (!notesWrapper) return;
            const nIndex = notesWrapper.querySelectorAll(".eligibility-criteria-note-item").length;
            const newNote = document.createElement("div");
            newNote.classList.add("", "mb-2", "eligibility-criteria-note-item");
            newNote.innerHTML = `
                <input type="text" class="form-control me-2"
                          name="{{ $parametar }}[notes][${nIndex}]">
                <button type="button" class="btn btn-danger remove-eligibility-criteria-note">Remove</button>
            `;
            notesWrapper.appendChild(newNote);
        }

        // Remove Note
        if (e.target.classList.contains("remove-eligibility-criteria-note")) {
            const note = e.target.closest(".eligibility-criteria-note-item");
            if (!note) return;
            const input = note.querySelector('input[name^="{{ $parametar }}[notes]"]');
            if (input) {
                const m = (input.getAttribute('name') || '').match(/\[notes\]\[(\d+)\]/);
                if (m) {
                    const nIndex = m[1];
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = "{{ $parametar }}[notes_remove]["+nIndex+"]";
                    hidden.value = '1';
                    note.appendChild(hidden);
                }
            }
            note.style.display = 'none';
        }
    });
});
</script>
