<div class="transfer-certificate-wrapper border p-3 mb-4" id="wrapper-{{ $parametar }}">
    {{-- Heading --}}
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[heading]"
               value="{{ $page->content[$parametar]['heading'] ?? '' }}">
    </div>

    {{-- Certificates (Title + URL) --}}
    <div class="mb-3">
        <label>Certificates</label>
        <div class="certificates-repeater">
            @php
                $certificates = $page->content[$parametar]['certificates'] ?? [];
            @endphp
            @foreach($certificates as $cIndex => $certificate)
                <div class="certificate-item border p-2 mb-2">
                    {{-- Title --}}
                    <input type="text" class="form-control mb-2"
                           name="{{ $parametar }}[certificates][{{ $cIndex }}][title]"
                           value="{{ $certificate['title'] ?? '' }}"
                           placeholder="Enter Title">

                    {{-- URL --}}
                    <input type="text" class="form-control mb-2"
                           name="{{ $parametar }}[certificates][{{ $cIndex }}][url]"
                           value="{{ $certificate['url'] ?? '' }}"
                           placeholder="Enter URL">

                    <button type="button" class="btn btn-danger remove-certificate">Remove</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="btn btn-success add-certificate">Add Certificate</button>
    </div>
</div>

{{-- Script for Add/Remove functionality --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    let wrapper = document.querySelector("#wrapper-{{ $parametar }}");

    // Add Certificate
    wrapper.querySelector(".add-certificate").addEventListener("click", function () {
        let cIndex = wrapper.querySelectorAll(".certificate-item").length;
        let newCertificate = document.createElement("div");
        newCertificate.classList.add("certificate-item", "border", "p-2", "mb-2");
        newCertificate.innerHTML = `
            <input type="text" class="form-control mb-2"
                   name="{{ $parametar }}[certificates][${cIndex}][title]"
                   placeholder="Enter Title">

            <input type="text" class="form-control mb-2"
                   name="{{ $parametar }}[certificates][${cIndex}][url]"
                   placeholder="Enter URL">

            <button type="button" class="btn btn-danger remove-certificate">Remove</button>
        `;
        wrapper.querySelector(".certificates-repeater").appendChild(newCertificate);
    });

    // Remove Certificate
    wrapper.addEventListener("click", function (e) {
        if (e.target.classList.contains("remove-certificate")) {
            e.target.closest(".certificate-item").remove();
        }
    });
});
</script>