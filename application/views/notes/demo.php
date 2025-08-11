Swal.fire({
                                    title: "Not Exists?",
                                    text: "Your GSTIN Number Not Exists in Vendor Table!",
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonColor: "#3085d6",
                                    cancelButtonColor: "#d33",
                                    confirmButtonText: "You Want To Add!"
                                    }).then((result) => {
                                    if (result.isConfirmed) {
                                        $('#inlineForm').modal('show');
                                    }
                                    else{
                                        window.location = 'Stock';
                                    }
                                });