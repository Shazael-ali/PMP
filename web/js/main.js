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
              if (!invoiceId || !projectId) {
        console.error("Invoice ID or Project ID is missing!");
        return;
    }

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

// $(document).ready(function () {
//     const projectId = $("#sub_project").val()

//     if (projectId) {
//         loadServices(projectId)
//         //loadSelectedService(projectId)
//     }

//     // Handle project selection on change (works for both create and update)
//     $("#sub_project").on("select2:select", function () {
//         const selectedProjectId = $(this).val()
//         if (selectedProjectId) {
//             // loadServices(selectedProjectId)
//              loadSelectedService(projectId)
//         } else {
//             $("#services-container").html("") // Clear services if no project selected
//         }
//     })

//     // Function to load services via AJAX
//     function loadServices (projectId) {
//         $.ajax({
//             url: "/invoice/get-services",
//             type: "GET",
//             data: { project_id: projectId },
//             success: function (response) {
//                 $("#services-container").html(response) // Populate services container
//             },
//             error: function (xhr, status, error) {
//                 console.error("Error loading services: ", status, error) // Log errors
//             },
//         })
//     }
//     function loadSelectedService (projectId) {
//         $.ajax({
//             url: '/invoice/get-invoiceDetails',
//             type: 'GET',
//             data: { project_id: projectId },
//             success: function (response) {
//                 $("#services-container").html(response)
//             },
//         })
//     }
