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

        // Checkbox
        const isChecked = checkboxEl.checked
        if (isChecked) {
            checkedAmounts.push(amount)
            subTotal += amount - taxAmount
        } else {
            const index = checkedAmounts.indexOf(amount)
            if (index !== -1) {
                checkedAmounts.splice(index, 1)
                subTotal -= amount - taxAmount
            }
        }

        // Update totals
        const totalAmount = checkedAmounts.reduce((acc, curr) => acc + curr, 0)
        document.getElementById("sub-total").innerText = subTotal.toLocaleString()
        document.getElementById("total").innerText = (
            totalAmount - 100
        ).toLocaleString()

        if (taxRate > 0) {
            document.getElementById("ta_tax").innerText = totalAmount.toLocaleString()
        }


    }
