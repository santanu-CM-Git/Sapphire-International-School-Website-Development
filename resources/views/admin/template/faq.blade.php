<div class="container mt-4">

	<div class="accordion" id="faqContentAccordion">

		{{-- FAQ Section (title + description) --}}
		<div class="accordion-item">
			<h2 class="accordion-header" id="headingFaq">
				<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq" aria-expanded="true" aria-controls="collapseFaq">
					FAQ Section
				</button>
			</h2>
			<div id="collapseFaq" class="accordion-collapse collapse show" aria-labelledby="headingFaq" data-bs-parent="#faqContentAccordion">
				<div class="accordion-body">
					@include('admin.template.partial.wizard.faq', ['parametar' => 'faq_section'])
				</div>
			</div>
		</div>

	</div>

</div>


