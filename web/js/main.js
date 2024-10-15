$(document).on("click", "#modalButton", function () {
	$("#modal").modal("show").find("#modalContent").load($(this).attr("value"))
})

$(document).on("click", ".update-modal-link", function (e) {
	e.preventDefault()

	$("#updateModal")
		.modal("show")
		.find("#updateModalContent")
		.load($(this).attr("href"))
})

// ajax request
$("#sub_project,#cus-id,#source-id").on("select2:select", function () {
	const projectId = $("#sub_project").val()
	const customerId = $("#cus-id").val()
    const sourceId = $("#source-id").val()


	if (projectId && customerId && sourceId) {
		$.ajax({
			url: "/invoice/get-services",
			type: "GET",
			data: {
				project_id: projectId,
				customer_id: customerId,
				source_id: sourceId,
			},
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
	const customerId = $("#cus-id").val()
	const sourceId = $("#source-id").val()

	if (projectId && sourceId && customerId) {
		const urlParams = new URLSearchParams(window.location.search)
		const invoice_id = urlParams.get("id")


		//load the invoice details
		loadSelectedService(invoice_id, projectId, sourceId, customerId)
	} else {
		$("#services-container").html("This Project has no data selected")
	}

	function loadSelectedService(invoiceId, projectId, sourceId, customerId) {
		$.ajax({
			url: "/invoice/get-invoice-details",
			type: "GET",
			data: {
				invoice_id: invoiceId,
				project_id: projectId,
				source_id: sourceId,
				customer_id: customerId,
			},
			success: function (response) {
                $("#services-container").html(response)
                start();
			},
		})
	}
})

// the right one
let checkedAmounts = []
let subTotal = 0

const calculateAmount = (row) => {
    const checkboxEl = row.querySelector(".checkbox")
	const qtyInput = row.querySelector(".qty")
	const rateElement = parseFloat(row.querySelector(".rate").value) || 0
	const discountInput = row.querySelector(".discount")
	const rateDiscountEl = row.querySelector(".discount-value")
	const unitEl = row.querySelector(".unit")
	const taxInput = row.querySelector(".tax")

	const amountInput = row.querySelector(".amount")

	// Invoice forms
	let subtotale = document.querySelector(".invoice_Subtotal")
	let amountTax = document.querySelector(".invoice_tax")
	let invoiceTotal = document.querySelector(".invoice_total")
	let invoiceDiscount = document.querySelector("#invoice-discount")

	// Helper function to calculate tax
	const calculateTax = (amount, taxRate) => amount * (taxRate / 100)

	let qty = parseFloat(qtyInput.value) || 0
	let amount = rateElement * qty
	let taxAmount = 0

	// Update the initial amount in the input
	amountInput.value = amount.toLocaleString()

	// Discount handling
	if (discountInput.value) {
		const discountValue = discountInput.value.trim()
		const firstChar = discountValue[0]

		unitEl.selectedIndex = firstChar === "-" ? 1 : 0

		if (firstChar === "-" && unitEl.value !== "%") {
			const discountAmount = parseFloat(discountValue)
			if (!isNaN(discountAmount)) {
				amount += discountAmount
				amountInput.value = amount.toLocaleString()
				rateDiscountEl.innerText = `(${amount.toLocaleString()})`
			}
		} else if (unitEl.value === "%") {
			const discountPercentage = parseFloat(discountInput.value)
			if (!isNaN(discountPercentage)) {
				const discount = (discountPercentage * amount) / 100
				amount -= discount
				amountInput.value = amount.toLocaleString()
				rateDiscountEl.innerText = `(${amount.toLocaleString()})`
			}
		}
	} else {
		rateDiscountEl.innerText = ""
	}

	// Tax handling
	const taxRate = parseFloat(taxInput.value) || 0
	if (taxRate > 0) {
		taxAmount = calculateTax(amount, taxRate)
		amount += taxAmount
		amountInput.value = amount.toLocaleString()
	}

	// After calculating the amount, update the total
    updateTotalAmount()

}

// while unchecked the checkbox
const  clearItem =(row) => {
    const checkboxEl = row.querySelector(".checkbox")
    const qtyInput = row.querySelector(".qty")
	const discountInput = row.querySelector(".discount")
	const unitEl = row.querySelector(".unit")
    const taxInput = row.querySelector(".tax")
    const originalTax = document.querySelector(".original_tax")
    const clearButton = row.querySelector(".clear-tax-btn")
    const amountInput = row.querySelector(".amount")
    const rateElement = parseFloat(row.querySelector(".rate").value)
    if (!checkboxEl.checked) {
        if (qtyInput) qtyInput.value = 1
        if (discountInput) discountInput.value = ""
        if(unitEl) unitEl.selectedIndex = 0
        if(taxInput) taxInput.value = originalTax.value
        undo(row, taxInput, clearButton, originalTax)


		}
}
const updateTotalAmount = () => {
	let totalAmount = 0
	let subTotal = 0
	let invoiceTax = 0
	let invoiceDiscount =
		parseFloat(document.querySelector(".invoice_discount").value) || 0

	let rows = document.querySelectorAll("tr") // Select all rows

	let anyCheckboxChecked = Array.from(rows).some(
		(row) => row.querySelector(".checkbox")?.checked,
	) // Check if any checkbox is checked

	if (!anyCheckboxChecked) {
        // If no checkbox is checked, reset all fields
		document.querySelector(".invoice_tax").value = "0.0"
		document.querySelector(".invoice_discount").value = ""
		document.querySelector(".invoice_total").value = "0.0"
		document.querySelector(".invoice_Subtotal").value = "0.0"

		return // Exit early
	}

	rows.forEach((row) => {
		const checkbox = row.querySelector(".checkbox")
		const taxInput = row.querySelector(".tax")
        const rateInput = row.querySelector(".rate")
        const qtyInput = row.querySelector(".qty")
		const discountInput = row.querySelector(".discount")
		const unitEl = row.querySelector(".unit")
		const amountInput = row.querySelector(".amount")

        if (checkbox && checkbox.checked) {

            // console.log('row amount', amountInput.value);

            let qty = parseFloat(qtyInput.value) || 0
            let rate = parseFloat(rateInput.value) || 0

            // Calculate row subtotal (before discount)
            let rowSubtotal = rate * qty

            // Handle discount
            if (discountInput && unitEl) {
                const discountValue = discountInput.value.trim()
                let discount = parseFloat(discountValue) || 0

                // Check if discount is percentage or flat
                if (unitEl.value === "%") {
                    discount = (discount / 100) * rowSubtotal
                    rowSubtotal -= discount
                    // console.log(`row rate :${rowSubtotal}`)
                    // console.log(`discount:${discount}`)
                } else {
                    //if is amount
                    rowSubtotal += discount
                }


            }

            // Add the row subtotal to the total subtotal
            subTotal += rowSubtotal
            // console.log("subTotal", subTotal)

            // Calculate tax only if tax rate is greater than 0
            let tax = 0
            const taxRate = parseFloat(taxInput?.value) || 0
            if (taxRate > 0) {
                tax = (rowSubtotal * taxRate) / 100
                invoiceTax +=  tax // Add tax for this row to the total tax
            }

            // Add the subtotal + tax to the total amount
            totalAmount += rowSubtotal + tax
        }
	})

	// Update subtotal and total fields
	document.querySelector(".invoice_Subtotal").value = subTotal.toLocaleString()

	// Update invoice-level tax field
	document.querySelector(".invoice_tax").value = invoiceTax.toLocaleString()


	// Apply invoice-level discount (if any)
	if (invoiceDiscount) {
		totalAmount -= invoiceDiscount
	}

	// Update the total amount field
	document.querySelector(".invoice_total").value = totalAmount.toLocaleString()
}

const clearUndoInput = (row, mode = 'click') => {
	const originalTax = document.querySelector(".original_tax")
	const taxInput = row.querySelector(".tax")
	const clearButton = row.querySelector(".clear-tax-btn")
    if (mode === 'click') {
        if (taxInput.value === '0') {
            undo(row, taxInput, clearButton, originalTax)
        } else {
            clear(row, taxInput, clearButton)
        }
    } else if (mode === 'load') {
        if (taxInput.value === '0') {
            clear(row, taxInput, clearButton)
        } else {
            undo(row, taxInput, clearButton,originalTax)
        }
    }
	updateTotalAmount()
	calculateAmount(row)
}

const clear = (element, input, button) => {
	input.value = 0
	button.innerText = "Undo"
    button.classList.remove("btn-success")
    console.log('this is button element',element)
	button.classList.add("btn-warning")
	button.classList.add("text-white")
}

const undo = (element, input, button, originalTax) => {
	input.value = originalTax.value
    button.innerText = "Clear"
	button.classList.remove("btn-warning")
	button.classList.add("btn-success")
}


function start() {
	document
		.querySelectorAll(".services-table-container tbody tr")
		.forEach((element) => {
			console.log(element)
			clearUndoInput(element, 'load')
		})
}

positiveNumber = (input) => {
	if (input.value < 0) {
		alert("The value must be a positive number.")
		input.value = ""
	}
}



//Invoice while selecting the invoice resource

$("#source-id").on("select2:select", function () {
	const sourceId = $("#source-id").val()

	if (sourceId) {
		$.ajax({
			type: "GET",
			url: "get-invoice-source",
			data: {
				source_id: sourceId,
			},
            success: function (response) {
                console.log(response);
                // console.log(response.invoiceNumber);
                $("#invoice-invoice_number").val(response.invoiceNumber)

			},
		})
	}
})















// let checkedAmounts = []
// let subTotal = 0

// // Helper function to format numbers as locale strings
// const formatAmount = (amount) => amount.toLocaleString()

// // Helper function to calculate discount
// const calculateDiscount = (amount, discountValue, unitEl) => {
// 	const discount = parseFloat(discountValue) || 0
// 	return unitEl.value === "%" ? (discount / 100) * amount : discount
// }

// // Helper function to calculate tax
// const calculateTax = (amount, taxRate) => amount * (taxRate / 100)

// // Main function to calculate amount for each row
// const calculateAmount = (element) => {
// 	const row = element.closest("tr")
// 	const checkboxEl = row.querySelector(".checkbox")
// 	const qtyInput = row.querySelector(".qty")
// 	const rateElement = parseFloat(row.querySelector(".rate").value) || 0
// 	const discountInput = row.querySelector(".discount")
// 	const rateDiscountEl = row.querySelector(".discount-value")
// 	const unitEl = row.querySelector(".unit")
// 	const taxInput = row.querySelector(".tax")
// 	const amountInput = row.querySelector(".amount")

// 	let qty = parseFloat(qtyInput.value) || 0
// 	let amount = rateElement * qty

// 	// Update the initial amount in the input
// 	amountInput.value = formatAmount(amount)

// 	// Handle discount
// 	if (discountInput && discountInput.value.trim()) {
// 		let discountAmount = calculateDiscount(
// 			amount,
// 			discountInput.value.trim(),
// 			unitEl,
// 		)
// 		amount -= discountAmount
// 		amountInput.value = formatAmount(amount)
// 		rateDiscountEl.innerText = `(${formatAmount(amount)})`
// 	}

// 	// Handle tax
// 	const taxRate = parseFloat(taxInput.value) || 0
// 	if (taxRate > 0) {
// 		const taxAmount = calculateTax(amount, taxRate)
// 		amount += taxAmount
// 		amountInput.value = formatAmount(amount)
// 	}

// 	// Update the total amounts
// 	updateTotalAmount()
// }

// // Function to update the total invoice values
// const updateTotalAmount = () => {
// 	let totalAmount = 0
// 	let subTotal = 0
// 	let invoiceTax = 0
// 	let invoiceDiscount =
// 		parseFloat(document.querySelector(".invoice_discount").value) || 0

// 	let rows = document.querySelectorAll("tr")
// 	let anyCheckboxChecked = Array.from(rows).some(
// 		(row) => row.querySelector(".checkbox")?.checked,
// 	)

// 	if (!anyCheckboxChecked) {
// 		// Reset if no checkbox is checked
// 		document.querySelector(".invoice_tax").value = "0"
// 		document.querySelector(".invoice_discount").value = ""
// 		document.querySelector(".invoice_total").value = "0"
// 		document.querySelector(".invoice_Subtotal").value = "0"
// 		return
// 	}

// 	rows.forEach((row) => {
// 		const checkbox = row.querySelector(".checkbox")

// 		if (checkbox && checkbox.checked) {
// 			const qtyInput = row.querySelector(".qty")
// 			const rateInput = row.querySelector(".rate")
// 			const discountInput = row.querySelector(".discount")
// 			const unitEl = row.querySelector(".unit")
// 			const taxInput = row.querySelector(".tax")

// 			let qty = parseFloat(qtyInput.value) || 0
// 			let rate = parseFloat(rateInput.value) || 0
// 			let rowSubtotal = rate * qty

// 			// Apply discount if applicable
// 			if (discountInput && unitEl) {
// 				const discountValue = discountInput.value.trim()
// 				rowSubtotal -= calculateDiscount(rowSubtotal, discountValue, unitEl)
// 			}

// 			// Calculate tax if applicable
// 			const taxRate = parseFloat(taxInput?.value) || 0
// 			let rowTax = taxRate > 0 ? calculateTax(rowSubtotal, taxRate) : 0
// 			invoiceTax += rowTax

// 			// Add to subtotal and total amount
// 			subTotal += rowSubtotal
// 			totalAmount += rowSubtotal + rowTax
// 		}
// 	})

// 	// Apply any invoice-level discount
// 	if (invoiceDiscount) {
// 		totalAmount -= invoiceDiscount
// 	}

// 	// Update subtotal, tax, and total fields
// 	document.querySelector(".invoice_Subtotal").value = formatAmount(subTotal)
// 	document.querySelector(".invoice_tax").value = formatAmount(invoiceTax)
// 	document.querySelector(".invoice_total").value = formatAmount(totalAmount)
// }
