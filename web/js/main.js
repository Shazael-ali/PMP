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




$("#sub_project,#cus-id, #invoice-invoice_source_id").on("select2:select", function () {
    const projectId = $("#sub_project").val()
	const customerId = $("#cus-id").val()
    const sourceId = $("#invoice-invoice_source_id").val()

    console.log(`customer:${customerId}`)
    console.log(`Source:${sourceId}`)
    console.log(`project:${projectId}`)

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

    if (projectId) {
        const urlParams = new URLSearchParams(window.location.search)
        const invoice_id = urlParams.get("id")
        console.log(invoice_id)

        //load the invoice details
        loadSelectedService(invoice_id, projectId)
    } else {
        $("#services-container").html("This Project has no data selected")
    }

    function loadSelectedService(invoiceId, projectId) {


        $.ajax({
            url: '/invoice/get-invoice-details',
            type: 'GET',
            data: {
                invoice_id: invoiceId,
                project_id: projectId
            },
            success: function (response) {
                $("#services-container").html(response)
            },
        })
    }


})

// let taxResponse = 0 ;
// $("#cus-id, #invoice-invoice_source_id").on("select2:select", function () {
// 	const customerId = $("#cus-id").val()
// 	const sourceId = $("#invoice-invoice_source_id").val()

// 	if (customerId && sourceId) {
// 		$.ajax({
// 			url: "/invoice/get-tax",
// 			type: "GET",
// 			data: {
// 				customer_id: customerId,
// 				source_id: sourceId,
// 			},
// 			success: function (response) {
//                 console.log("request success")
//                 taxResponse = response;
// 				console.log(response)
// 			},
// 		})
// 		console.log(`Customer: ${customerId}`)
// 		console.log(`Source: ${sourceId}`)
// 	}
// })

// console.log(`tax response:${taxResponse}`)

// async function getTax(customerId, sourceId) {
// 	const response = await fetch(`/invoice/get-tax?customer_id=${customerId}&source_id=${sourceId}`,
// 	)
// 	return response.json() // Assuming the server returns JSON data
// }
// let tax = null
// $("#cus-id, #invoice-invoice_source_id").on("select2:select",
// 	async function () {
// 		const customerId = $("#cus-id").val()
// 		const sourceId = $("#invoice-invoice_source_id").val()

// 		if (customerId && sourceId) {
// 			try {
// 				const taxResponse = await getTax(customerId, sourceId)
//                 console.log(`Tax Response: ${taxResponse.tax}`)
//                 tax = taxResponse.tax
//                 getResponseTax()
//                  // document.getElementByClassName("taxValue").value = "test"
//                $(".taxValue").innerText= tax

// 			} catch (error) {
// 				console.error("Error fetching tax data:", error)
// 			}
// 		}

// 		console.log(`Customer: ${customerId}`)
// 		console.log(`Source: ${sourceId}`)
// 	},
// )

// function getResponseTax() {
// 	console.log(`Global Tax Value: ${tax}`)
// 	// Now you can use the global `tax` value in this function or any other function
// }


// the right one
let checkedAmounts = []
let subTotal = 0


const calculateAmount = (element) => {
    const row = element.closest("tr")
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
   // ClearTax()
}




const updateTotalAmount = () => {
    let totalAmount = 0
    let subTotal = 0
    let invoiceTax = 0
    let invoiceDiscount = parseFloat(document.querySelector(".invoice_discount").value) || 0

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

        if (checkbox && checkbox.checked) {
            const qtyInput = row.querySelector(".qty")
            const discountInput = row.querySelector(".discount")
            const unitEl = row.querySelector(".unit")
            const amountInput = row.querySelector(".amount")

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
                }

                // Apply discount
                rowSubtotal += discount
            }

            // Add the row subtotal to the total subtotal
            subTotal += rowSubtotal

            // Calculate tax only if tax rate is greater than 0
            let tax = 0
            const taxRate = parseFloat(taxInput?.value) || 0
            if (taxRate > 0) {
                tax = (rowSubtotal * taxRate) / 100
                invoiceTax += rowSubtotal + tax // Add tax for this row to the total tax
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

// const ClearTax = (element) => {
//     const row = element.closest("tr")

//     const clearTaxInput = row.querySelector(".clearTax")
//     const taxInput = row.querySelector(".tax")
//     if (taxInput) {
//         taxInput.value = ""
//     }

// }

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
