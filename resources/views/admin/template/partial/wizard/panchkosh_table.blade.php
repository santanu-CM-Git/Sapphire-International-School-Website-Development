<div class="panchkosh-wrapper border p-3">
    {{-- Heading --}}
    <div class="mb-3">
        <label>Heading</label>
        <input type="text" class="form-control"
               name="{{ $parametar }}[heading]"
               value="{{ $page->content[$parametar]['heading'] ?? '' }}">
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label>Description</label>
        <textarea class="form-control"
                  name="{{ $parametar }}[description]">{{ $page->content[$parametar]['description'] ?? '' }}</textarea>
    </div>

    {{-- Panchkosh Rows --}}
    <div id="panchkosh-rows">
        @php $rows = $page->content[$parametar]['rows'] ?? []; @endphp
        @foreach($rows as $r => $row)
            <div class="panchkosh-row border p-3 mb-3" data-row-index="{{ $r }}">
                <label>Panchkosh</label>
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[rows][{{ $r }}][panchkosh]"
                       value="{{ $row['panchkosh'] ?? '' }}">

                <label>Core Value</label>
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[rows][{{ $r }}][core_value]"
                       value="{{ $row['core_value'] ?? '' }}">

                <label>Integration in Curriculum</label>
                <div class="integration-wrapper mb-2">
                    @foreach(($row['integration'] ?? []) as $i => $integration)
                        <div class="integration-item d-flex mb-2">
                            <input type="text" class="form-control me-2"
                                   name="{{ $parametar }}[rows][{{ $r }}][integration][{{ $i }}]"
                                   value="{{ $integration }}">
                            <button type="button" class="btn btn-danger btn-sm remove-integration">x</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success btn-sm add-integration">+ Add Integration</button>

                <button type="button" class="btn btn-danger btn-sm remove-row mt-2">Remove Row</button>
            </div>
        @endforeach
    </div>

    <button type="button" class="btn btn-primary btn-sm mt-3" id="add-row">+ Add Panchkosh Row</button>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
    let rowIndex = {{ count($rows) ?? 0 }};

    document.body.addEventListener("click", function(e) {

        // Add Row
        if (e.target.id === "add-row") {
            let wrapper = document.getElementById("panchkosh-rows");
            let div = document.createElement("div");
            div.classList.add("panchkosh-row","border","p-3","mb-3");
            div.setAttribute("data-row-index", rowIndex);
            div.innerHTML = `
                <label>Panchkosh</label>
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[rows][${rowIndex}][panchkosh]">

                <label>Core Value</label>
                <input type="text" class="form-control mb-2"
                       name="{{ $parametar }}[rows][${rowIndex}][core_value]">

                <label>Integration in Curriculum</label>
                <div class="integration-wrapper mb-2"></div>
                <button type="button" class="btn btn-success btn-sm add-integration">+ Add Integration</button>

                <button type="button" class="btn btn-danger btn-sm remove-row mt-2">Remove Row</button>
            `;
            wrapper.appendChild(div);
            rowIndex++;
        }

        // Remove Row
        if (e.target.classList.contains("remove-row")) {
            e.target.closest(".panchkosh-row").remove();
        }

        // Add Integration
        if (e.target.classList.contains("add-integration")) {
            let row = e.target.closest(".panchkosh-row");
            let wrapper = row.querySelector(".integration-wrapper");
            let rIndex = row.getAttribute("data-row-index");
            let iIndex = wrapper.querySelectorAll(".integration-item").length;

            let div = document.createElement("div");
            div.classList.add("integration-item","d-flex","mb-2");
            div.innerHTML = `
                <input type="text" class="form-control me-2"
                       name="{{ $parametar }}[rows][${rIndex}][integration][${iIndex}]">
                <button type="button" class="btn btn-danger btn-sm remove-integration">x</button>
            `;
            wrapper.appendChild(div);
        }

        // Remove Integration
        if (e.target.classList.contains("remove-integration")) {
            e.target.closest(".integration-item").remove();
        }
    });
});
</script>
