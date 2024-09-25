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



// let checkedAmounts = []
// //without vAT
// let subTotal = 0;
// const calculateAmount = (element) => {

//     const row = element.closest("tr");
//     const checkboxEl = row.querySelector(".checkbox");
//     const qtyInput = row.querySelector(".qty");
//     const rateElement = parseFloat(row.querySelector(".rate").value) || 0; // Ensure it's a number
//     const discountInput = row.querySelector(".discount");
//     const rateDiscountEl = row.querySelector(".discount-value");
//     const unitEl = row.querySelector(".unit");
//     const taxInput = row.querySelector(".tax");
//     const amountInput = row.querySelector(".amount");

//     // Helper function to calculate tax
//     const calculateTax = (originalAmount, taxRate) => {
//         return originalAmount * (taxRate / 100);
//     };

//     let qty = parseFloat(qtyInput.value) || 0; // Default to 0 if not a number
//     let amount = rateElement * qty; // Initial amount calculation
//     console.log(`Initial Amount: ${amount}`);

//     // Set the amount input value
//     amountInput.value = amount.toLocaleString();

//     // Handle discount calculations
//     if (discountInput) {
//         const discountValue = discountInput.value.trim();
//         const firstChar = discountValue[0];

//         if (firstChar === '-') {
//             unitEl.selectedIndex = 1; // Set to discount
//         } else {
//             unitEl.selectedIndex = 0; // Set to other
//         }

//         if (firstChar === '-' && unitEl.value !== '%') {
//             const discountAmount = parseFloat(discountValue);
//             if (!isNaN(discountAmount)) {
//                 amount += discountAmount;
//                 amountInput.value = amount.toLocaleString();
//                 rateDiscountEl.innerText = `(${amount.toLocaleString()})`;
//                 console.log(`Updated Amount after discount: ${amount}`);
//             } else {
//                 console.error("Invalid discount value");
//             }
//         }
//     }

//     // Handle percentage discounts
//     if (unitEl.value === '%') {
//         const discountPercentage = parseFloat(discountInput.value);
//         if (!isNaN(discountPercentage)) {
//             const discount = (discountPercentage * amount) / 100;
//             amount -= discount;
//             amountInput.value = amount.toLocaleString();
//             rateDiscountEl.innerText = `(${amount.toLocaleString()})`;
//             console.log(`Updated Amount after percentage discount: ${amount}`);
//         }
//     }

//     // Calculate tax if applicable
//     const taxRate = parseFloat(taxInput.value) || 0;
//      let taxAmount =0
//     if (taxRate > 0) {
//        taxAmount = calculateTax(amount, taxRate)
//         amount += taxAmount;
//         amountInput.value = amount.toLocaleString();
//         console.log(`Final Amount after tax: ${amount}`);
//     }

//    const isChecked = checkboxEl.checked
// 		console.log(`Checkbox checked: ${isChecked}`)
// 		if (isChecked) {
//             checkedAmounts.push(amount)
//             subTotal += amount - taxAmount

//             document.getElementById("sub-total").innerText = subTotal.toLocaleString()
//         } else {
// 					// If the checkbox is unchecked, reset quantity to 1
// 					// // qtyInput.value = 1
// 					// // qty = 1 // Update the quantity variable
// 					// // amount = rateElement * qtyInput.value
// 					// amountInput.value = amount.toLocaleString()
// 					const index = checkedAmounts.indexOf(amount)
// 					if (index !== -1) {
// 						checkedAmounts.splice(index, 1)
// 						subTotal += amount - taxAmount
// 						document.getElementById("sub-total").innerText =
// 							subTotal.toLocaleString()
// 					}
// 				}
//     TotalAmount = checkedAmounts.reduce((acc, curr) => acc + curr, 0)

//     console.log(`Total Amount: ${TotalAmount}`)
//     if (taxRate > 0) {
//         document.getElementById("ta_tax").innerText = TotalAmount.toLocaleString()
//     }
//     if (true) {
//         TotalAmount -= 100
//         document.getElementById("total").innerText =
// 					TotalAmount.toLocaleString()
//     } else {
//          document.getElementById("total").innerText =
// 						TotalAmount.toLocaleString()
//     }

//     document.getElementById("sub-total").innerText = subTotal.toLocaleString()

// };

    // let checkedAmounts = []
    // let subTotal = 0

    // const calculateAmount = (element) => {
    //     const row = element.closest("tr")
    //     const checkboxEl = row.querySelector(".checkbox")
    //     const qtyInput = row.querySelector(".qty")
    //     const rateElement = parseFloat(row.querySelector(".rate").value) || 0
    //     const discountInput = row.querySelector(".discount")
    //     const rateDiscountEl = row.querySelector(".discount-value")
    //     const unitEl = row.querySelector(".unit")
    //     const taxInput = row.querySelector(".tax")
    //     const amountInput = row.querySelector(".amount")

    //     //invoice forms
    //     let subtotale = document.querySelector(".invoice_Subtotal");
    //     let amountTax =  document.querySelector(".invoice_tax");
    //     let invoiceTotal = document.querySelector(".invoice_total");
    //     let invoiceDiscount = document.querySelector("#invoice-discount");
    //     console.log(subtotale);

    //     // Helper function to calculate tax
    //     const calculateTax = (amount, taxRate) => amount * (taxRate / 100)

    //     let qty = parseFloat(qtyInput.value) || 0
    //     let amount = rateElement * qty
    //     let taxAmount = 0

    //     // Update the initial amount in the input
    //     amountInput.value = amount.toLocaleString()

    //     // Discount handling
    //     if (discountInput) {
    //         const discountValue = discountInput.value.trim()
    //         const firstChar = discountValue[0]

    //         unitEl.selectedIndex = firstChar === "-" ? 1 : 0

    //         if (firstChar === "-" && unitEl.value !== "%") {
    //             const discountAmount = parseFloat(discountValue)
    //             if (!isNaN(discountAmount)) {
    //                 amount += discountAmount
    //                 amountInput.value = amount.toLocaleString()
    //                 rateDiscountEl.innerText = `(${amount.toLocaleString()})`
    //             }
    //         } else if (unitEl.value === "%") {
    //             const discountPercentage = parseFloat(discountInput.value)
    //             if (!isNaN(discountPercentage)) {
    //                 const discount = (discountPercentage * amount) / 100
    //                 amount -= discount
    //                 amountInput.value = amount.toLocaleString()
    //                 rateDiscountEl.innerText = `(${amount.toLocaleString()})`
    //             }
    //         }
    //     }

    //     // Tax handling
    //     const taxRate = parseFloat(taxInput.value) || 0
    //     if (taxRate > 0) {
    //         taxAmount = calculateTax(amount, taxRate)
    //         amount += taxAmount
    //         amountInput.value = amount.toLocaleString()
    //     }

    //     // Checkbox
    //     const isChecked = checkboxEl.checked
    //     if (isChecked) {
    //        if (!checkedAmounts.includes(amount)) {
    //            checkedAmounts.push(amount)
    //            console.log(amount);
    //            console.log(checkedAmounts)
	// 			subTotal += amount - taxAmount
	// 		}
    //     } else {
    //         const index = checkedAmounts.indexOf(amount)
    //         if (index !== -1) {
    //             checkedAmounts.splice(index, 1)
    //             subTotal -= amount - taxAmount
    //         }
    //     }

    //     // Update totals
    //     const totalAmount = checkedAmounts.reduce((acc, curr) => acc + curr, 0)
    //    // invoiceTotal.value = totalAmount - invoiceDiscount.value
    //     invoiceTotal.value = totalAmount.toLocaleString()
    //     document.getElementById("sub-total").innerText = subTotal.toLocaleString()
    //     // invoice sub totale
    //     subtotale.value = subTotal.toLocaleString()




    //     if (taxRate > 0) {
    //         document.getElementById("ta_tax").innerText = totalAmount.toLocaleString()
    //        amountTax.value = totalAmount.toLocaleString()
    //     }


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
		document.querySelector(".invoice_tax").value = "0"
		document.querySelector(".invoice_discount").value = ""
		document.querySelector(".invoice_total").value = "0"
		document.querySelector(".invoice_Subtotal").value = "0"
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
				invoiceTax += rowSubtotal+ tax // Add tax for this row to the total tax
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
positiveNumber = (input) => {
    if (input.value < 0) {
       alert("The value must be a positive number.")
       input.value = ""
    }
}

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
