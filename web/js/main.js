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
	if (discountInput) {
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
	}

	// Tax handling
	const taxRate = parseFloat(taxInput.value) || 0
	if (taxRate > 0) {
		taxAmount = calculateTax(amount, taxRate)
		amount += taxAmount
		amountInput.value = amount.toLocaleString()
	}

	// After calculating the amount, update the total
	updateTotalAmount(amount)
}

const updateTotalAmount = () => {
    let totalAmount = 0
    let subTotal = 0
    let invoiceDiscount = document.querySelector(".invoice_discount")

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
        let taxInput = row.querySelector(".tax")
        if (checkbox && checkbox.checked) {
            const amountInput = row.querySelector(".amount")
            const rateInput = row.querySelector(".rate")

            // const amount = parseFloat(amountInput.value.replace(/,/g, "")) || 0
            //  const taxRate = parseFloat(taxInput.value) || 0
            //  const tax = amount * (taxRate / 100)
            // subTotal = amount - tax
            // console.log(subTotal)
            // totalAmount += amount
            const amount = parseFloat(amountInput.value.replace(/,/g, "")) || 0;
            const taxRate = parseFloat(taxInput.value) || 0;
            const tax = amount * (taxRate / 100);

            subTotal += amount - tax // Add amount to subTotal without tax
            totalAmount += amount -l tax; // Add amount and tax to totalAmount


            if (taxInput.value > 0) {
                document.querySelector(".invoice_tax").value =
                    totalAmount.toLocaleString()

            }

        }
	})

      document.querySelector(".invoice_Subtotal").value =
				subTotal.toLocaleString()
    if (invoiceDiscount.value) {
        totalAmount -= invoiceDiscount.value
        	document.querySelector(".invoice_total").value =
						totalAmount.toLocaleString()
    } else {

        	document.querySelector(".invoice_total").value =
						totalAmount.toLocaleString()
    }
			// You can also calculate the tax and other fields if needed

}
