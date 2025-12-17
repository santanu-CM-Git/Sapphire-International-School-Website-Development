@php
    $faqs = old("$parametar.items", $page->content[$parametar]['items'] ?? []);
@endphp

<div class="border p-3">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<label class="mb-0">FAQs</label>
		<button type="button" class="btn btn-primary btn-sm" id="add-{{ $parametar }}-faq">+ Add FAQ</button>
	</div>

	<div id="{{ $parametar }}-faqs-wrapper">
		@forelse($faqs as $index => $faq)
			<div class="faq-item border p-3 mb-3">
				<div class="mb-3">
					<label>Title</label>
					<input type="text" class="form-control"
						name="{{ $parametar }}[items][{{ $index }}][title]"
						value="{{ $faq['title'] ?? '' }}">
				</div>
				<div class="mb-3">
					<label>Description</label>
					<textarea class="form-control" rows="4"
						name="{{ $parametar }}[items][{{ $index }}][description]">{{ $faq['description'] ?? '' }}</textarea>
				</div>
				<button type="button" class="btn btn-danger btn-sm remove-faq">Remove</button>
			</div>
		@empty
			<div class="faq-item border p-3 mb-3">
				<div class="mb-3">
					<label>Title</label>
					<input type="text" class="form-control"
						name="{{ $parametar }}[items][0][title]">
				</div>
				<div class="mb-3">
					<label>Description</label>
					<textarea class="form-control" rows="4"
						name="{{ $parametar }}[items][0][description]"></textarea>
				</div>
				<button type="button" class="btn btn-danger btn-sm remove-faq">Remove</button>
			</div>
		@endforelse
	</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
	let wrapper = document.getElementById('{{ $parametar }}-faqs-wrapper');
	let addBtn = document.getElementById('add-{{ $parametar }}-faq');
	let faqIndex = wrapper ? wrapper.querySelectorAll('.faq-item').length : 0;

	if (addBtn) {
		addBtn.addEventListener('click', function () {
			let div = document.createElement('div');
			div.classList.add('faq-item', 'border', 'p-3', 'mb-3');
			div.innerHTML = `
				<div class="mb-3">
					<label>Title</label>
					<input type="text" class="form-control" name="{{ $parametar }}[items][${faqIndex}][title]">
				</div>
				<div class="mb-3">
					<label>Description</label>
					<textarea class="form-control" rows="4" name="{{ $parametar }}[items][${faqIndex}][description]"></textarea>
				</div>
				<button type="button" class="btn btn-danger btn-sm remove-faq">Remove</button>
			`;
			wrapper.appendChild(div);
			faqIndex++;
		});
	}

	if (wrapper) {
		wrapper.addEventListener('click', function (e) {
			if (e.target && e.target.classList.contains('remove-faq')) {
				const item = e.target.closest('.faq-item');
				if (item && wrapper.children.length > 1) {
					item.remove();
				}
			}
		});
	}
});
</script>


