$(document).on('click', '#modalButton', function () {
    $('#modal').modal('show')
        .find('#modalContent')
        .load($(this).attr('value'));
});


$(document).on("click", ".update-modal-link", function (e) {
    e.preventDefault();

    $("#updateModal")
        .modal("show")
        .find("#updateModalContent")
        .load($(this).attr("href"));
});




$("#sub_project").on("select2:select", function () {
    const projectId = $(this).val()
	console.log(projectId)
	if (projectId) {
		$.ajax({
			url: "/invoice/get-services",
			type: "GET",
			data: { project_id: projectId },
			success: function (response) {
				$("#services-container").html(response)
			},
		})
	} else {
		$("#services-container").html("")
	}
})

$(document).ready(function () {
	const projectId = $("#sub_project").val()

	if (projectId) {
		const urlParams = new URLSearchParams(window.location.search)
		const invoice_id = urlParams.get("id")
		console.log(invoice_id)

		//load the invoice details
        loadSelectedService(invoice_id,projectId)
	} else {
		$("#services-container").html("This Project has no data selected")
	}

    function loadSelectedService (invoiceId, projectId) {


	        $.ajax({
	            url: '/invoice/get-invoice-details',
	            type: 'GET',
	            data: { invoice_id: invoiceId,project_id:projectId},
	            success: function (response) {
	                $("#services-container").html(response)
	            },
	        })
	    }


})


const calculateAmount = (element) => {
        console.log('auto')
			const row = element.closest("tr")
			const qtyInput = row.querySelector(".qty")
			const rateElement = row.querySelector(".rate").value
			const discountInput = row.querySelector(".discount")
			const taxInput = row.querySelector(".tax")
            const amountInput = row.querySelector(".amount")
             function calculateTax(originalAmount, taxRate) {
					const taxAmount = originalAmount * (taxRate / 100)
					return taxAmount
				}

			let qty = 0
			let rate = 0
			let discount = 0
            let tax = 0
            let amount

    if (qtyInput) {
        qty = +qtyInput.value;
         amount = rateElement * qty;
        console.log(`Amount: ${amount}`)
        if (amount) {
            amountInput.value = amount.toLocaleString()

            console.log(amountInput);

				}
    }
    if (discountInput) {
        console.log(amount);
        console.log(discountInput.value);
        // const discountAmount = (originalAmount * discountPercentage) / 100

		// 		// Calculate the final amount after discount
		// 		const finalAmount = originalAmount - discountAmount
        discount = (discountInput.value * amount) / 100
        console.log(`discount: ${discount}`)
        amount = amount - discount
        amountInput.value = amount.toLocaleString()
        console.log(`amount: ${amount}`)

    }

    if (taxInput.value != 0) {
          console.log(`tax: ${taxInput.value}`)
        console.log(taxInput.value)

        amount = amount + calculateTax(amount, taxInput.value);
        amountInput.value = amount.toLocaleString()
         console.log(amount.toLocaleString())
        console.log(amountInput.value);

		}

    // // console.log(rateElement);
	// // 		if (rateElement) {
    // //             rate = +rateElement.textContent
    // //             console.log(`rate: ${rate}`)
    // // 		}
    // console.log(`rate: ${rateElement}`)
    // console.log(discountInput);
	// 		if (discountInput) {
	// 			discount = +discountInput.value
    //         }
    // console.log(`discount: ${discount}`);
	// 		if (taxInput) {
	// 			tax = +taxInput.value
	// 		}
    //         // console.log(`qty: ${qty}`)
    //         // console.log(`rate: ${rate}`)
    //         // console.log(`discount: ${discount}`)
    //         // console.log(`tax: ${tax}`)
    // // Calculate the amount
    //        //  console.log(`Amount: ${amountInput}`)
	// 		const amount =
	// 			qty * rate - qty * rate * (discount / 100) + qty * rate * (tax / 100)
    //           //  console.log(`Amount: ${amount}`);
	// 		// Update the amount field

	// 		if (amountInput) {
	// 			amountInput.value = amount.toFixed(2)
	// 		}
		}
