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


// const calculateAmount = (element) => {
//         console.log('auto')
// 			const row = element.closest("tr")
//             const checkboxEl = row.querySelector(".checkbox")
// 			const qtyInput = row.querySelector(".qty")
// 			const rateElement = row.querySelector(".rate").value
// 			const discountInput = row.querySelector(".discount")
//             const  rateDiscountEl = row.querySelector(".discount-value")
//             const  unitEl = row.querySelector(".unit")
// 			const taxInput = row.querySelector(".tax")
//             const amountInput = row.querySelector(".amount")
//              function calculateTax(originalAmount, taxRate) {
// 					const taxAmount = originalAmount * (taxRate / 100)
// 					return taxAmount
// 				}

// 			let qty = 0
// 			let rate = 0
// 			let discount = 0
//             let tax = 0
//             let amount

//     if (qtyInput) {
//         qty = +qtyInput.value;
//          amount = rateElement * qty;
//         console.log(`Amount: ${amount}`)
//         if (amount) {
//             amountInput.value = amount.toLocaleString()

//             console.log(amountInput);

// 				}
//     }
//     if (discountInput) {
//        const discountValue = discountInput.value.trim();  // Get the input value and trim any whitespace
//       const firstChar = discountValue[0];  // Get the first character
//       let text =  discountInput.value.toString()
//       console.log(text);

//      const firstTwoChars = text.slice(0, 1);
//      console.log(firstTwoChars);
//     // console.log(firstChar);

//       if(firstChar === '-'){

//          console.log(unitEl.options[1].value);

//            unitEl.selectedIndex = 1;

//        }else{
//             unitEl.selectedIndex = 0 ;
//        }

//     if (firstChar === '-' && unitEl.value !== '%') {
//         const discountAmount = parseFloat(discountValue);  // Convert the input to a number
//         if (!isNaN(discountAmount)) {
//             amount = amount + discountAmount;
//            amountInput.value = amount.toLocaleString()
//            rateDiscountEl.innerText= '('+ amount.toLocaleString() + ') '
//             console.log(amount);  // Log the updated amount
//         } else {
//             console.error("Invalid discount value");
//         }
//     }

//     }
//     console.log(unitEl);
//     if(unitEl.value){
//         console.log(`unit : ${unitEl.value}`)
//         if (unitEl.value =='%'){
//            console.log('pourcentage mood');
//             discount = (discountInput.value * amount) / 100
//             amount = amount - discount
//             amountInput.value = amount.toLocaleString()
//            rateDiscountEl.innerText= '('+ amount.toLocaleString() + ') '
//            console.log(`amount: ${amount}`)
//         }else {
//                console.log(`amount: ${amount}`)
//                console.log(typeof amount)
//                console.log(discountInput.value)
//               console.log('should - the rate');
//         }

//     }

//     if (taxInput.value != 0) {
//           console.log(`tax: ${taxInput.value}`)
//         console.log(taxInput.value)

//         amount = amount + calculateTax(amount, taxInput.value);
//         amountInput.value = amount.toLocaleString()
//          console.log(amount.toLocaleString())
//         console.log(amountInput.value);

// 		}

//         let isChecked = checkboxEl.checked;
//         console.log(checkboxEl);
//         console.log(isChecked);
//         if(isChecked){

//         }

// }

const calculateAmount = (element) => {
    const row = element.closest("tr");
    const checkboxEl = row.querySelector(".checkbox");
    const qtyInput = row.querySelector(".qty");
    const rateElement = row.querySelector(".rate").value;
    const discountInput = row.querySelector(".discount");
    const rateDiscountEl = row.querySelector(".discount-value");
    const unitEl = row.querySelector(".unit");
    const taxInput = row.querySelector(".tax");
    const amountInput = row.querySelector(".amount");


    let qty = qtyInput ? +qtyInput.value : 0;
    let rate = +rateElement;
    let discount = +discountInput.value || 0;
    let amount = rate * qty;

    if (discount) {
        if (unitEl.value === '%') {
            discount = (discount * amount) / 100;
        }
        amount -= discount;
        rateDiscountEl.innerText = `(${amount.toLocaleString()})`;
    }

    if (taxInput.value) {
        const taxAmount = amount * (taxInput.value / 100);
        amount += taxAmount;
    }

    amountInput.value = amount.toLocaleString();
    console.log(amount);

      updateTotalAmount();

    function updateTotalAmount() {
        const totalInputs = document.querySelectorAll('.amount');
       // console.log(totalInputs.value);
        totalAmount = Array.from(totalInputs).reduce((sum, input) => {
            return sum + (parseFloat(input.value.replace(/,/g, '')) || 0);
        }, 0);
        console.log(totalAmount)
        console.log(document.querySelector('.sub-total'));
        document.querySelector('.sub-total').innerText = totalAmount.toLocaleString();
    }
};
