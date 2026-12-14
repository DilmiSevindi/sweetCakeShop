function signUp() {
    var firstName = document.getElementById("fname");
    var lastName = document.getElementById("lname");
    var email = document.getElementById("email");
    var userName = document.getElementById("username");
    var password = document.getElementById("password");
    var mobile = document.getElementById("mobile");
    var gender = document.getElementById("gender");

    var f = new FormData();
    f.append("fn", firstName.value);
    f.append("ln", lastName.value);
    f.append("e", email.value);
    f.append("un", userName.value);
    f.append("pw", password.value);
    f.append("m", mobile.value);
    f.append("g", gender.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);
            if (t == "Success") {
                document.getElementById("msg").innerHTML = "Registration successfull";
                document.getElementById("msg").className = "alert alert-success";
                document.getElementById("msgdiv").className = "d-block";
            } else {
                document.getElementById("msg").innerHTML = t;
                document.getElementById("msgdiv").className = "d-block";
            }
        }
    }

    r.open("POST", "signUpProcess.php", true);
    r.send(f);

}

function reLoad() {
    location.reload();
}

function signIn() {
    var email = document.getElementById("email");
    var password = document.getElementById("password");
    var rememberMe = document.getElementById("rememberMe");

    var f = new FormData();
    f.append("e", email.value);
    f.append("pw", password.value);
    f.append("rm", rememberMe.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "home.php";
            } else {
                document.getElementById("msg1").innerHTML = t;
                document.getElementById("msgDiv1").className = "d-block";
            }
        }
    }

    r.open("POST", "signInProcess.php", true);
    r.send(f);
}

function adminSignIn() {
    var userName = document.getElementById("username");
    var password = document.getElementById("password");

    var f = new FormData();
    f.append("us", userName.value);
    f.append("pw", password.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "adminDashboard.php";
            } else {
                document.getElementById("msg3").innerHTML = t;
                document.getElementById("msgDiv3").className = "d-block";
            }
        }
    }

    r.open("POST", "adminSignInProcess.php", true);
    r.send(f);


}

function changeView() {
    var r = document.getElementById("navContent");
    r.classList.toggle("d-none");

}

function UserStaus(id) {
    var user_id = id;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "deactivate" || t == "activate") {
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "changeUserStatusProcess.php?uid=" + user_id, true);
    r.send();
}

//customer search
function cuSearch(x) {
    var customerSearch = document.getElementById("search");
    var page = x;

    // alert(customerSearch.value);
    // alert(x);

    var f = new FormData();

    f.append("cs", customerSearch.value);
    f.append("p", page);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);
            document.getElementById("customer").innerHTML = t;
        }
    }

    r.open("POST", "cuSearchProcess.php", true);
    r.send(f);
}

function reLoad() {
    location.reload();
}


function categoryRegiseter() {
    var category = document.getElementById("category");

    var f = new FormData();
    f.append("c", category.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                reLoad();

            } else {

                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                });
            }
        }
    }

    r.open("POST", "categoryRegProcess.php", true);
    r.send(f);
}

function shapeRegister() {
    var shape = document.getElementById("shape");

    var f = new FormData();
    f.append("s", shape.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);

            if (t == "success") {
                reLoad();

            } else {

                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                });
            }
        }
    }

    r.open("POST", "shapeRegistrationProcess.php", true);
    r.send(f);
}

function FlavorRegistration() {
    var flavor = document.getElementById("fid");

    var f = new FormData();
    f.append("fl", flavor.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);

            if (t == "success") {
                reLoad();

            } else {

                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                });
            }
        }
    }

    r.open("POST", "flavorRegistrationProcess.php", true);
    r.send(f);

}

function Deleteshape(sid) {
    var shapeId = sid;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                reLoad();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                });
            }
        }
    }

    r.open("GET", "DeleteShapeProcess.php?s=" + shapeId, true);
    r.send();
}

function Deleteflavor(dfl) {
    var flavorId = dfl;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                reLoad();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                });
            }
        }
    }

    r.open("GET", "deleteflavorProcess.php?fd=" + flavorId, true);
    r.send();

}

function DeleteCategory(cid) {
    var categoryId = cid;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                reLoad();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                });
            }
        }
    }

    r.open("GET", "deleteCategoryProcess.php?cid=" + categoryId, true);
    r.send();

}

function addProduct() {
    var category = document.getElementById("category");
    var shape = document.getElementById("shape");
    var flavor = document.getElementById("flavor");
    var title = document.getElementById("title");
    var weight = document.getElementById("weight");
    var price = document.getElementById("price");
    var toColombo = document.getElementById("toColombo");
    var outOfColombo = document.getElementById("outOfColombo");
    var Description = document.getElementById("comment");
    var profileImg = document.getElementById("profileImg");

    var f = new FormData();
    f.append("c", category.value);
    f.append("s", shape.value);
    f.append("f", flavor.value);
    f.append("t", title.value);
    f.append("w", weight.value);
    f.append("p", price.value);
    f.append("toc", toColombo.value);
    f.append("ouc", outOfColombo.value);
    f.append("d", Description.value);
    f.append("img", profileImg.files[0]);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                reLoad();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                    footer: '<a href="#">Why do I have this issue?</a>'
                });
            }

        }
    }

    r.open("POST", "addProductProcess.php", true);
    r.send(f);


}

//admin product search
function adminStockSearch(x) {
    var adminProductSearch = document.getElementById("prs");
    var page = x;

    var f = new FormData();

    f.append("aps", adminProductSearch.value);
    f.append("p", page);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);
            document.getElementById("adminProductSearch").innerHTML = t;
        }
    }

    r.open("POST", "adminProductSearchProcess.php", true);
    r.send(f);
}

function upDateProductIdPass(pid) {
    var productId = pid;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;

            if (t == "success") {
                window.location = "updateProduct.php";
            } else {
                alert(t);
            }
        }
    }

    r.open("GET", "updateProductIdPassProcess.php?pid=" + productId, true);
    r.send();
}

function updateProduct() {
    var title = document.getElementById("title");
    var price = document.getElementById("price");
    var toColombo = document.getElementById("DCC");
    var outOfColombo = document.getElementById("DOC");
    var Description = document.getElementById("des");

    var f = new FormData();
    f.append("t", title.value);
    f.append("p", price.value);
    f.append("toc", toColombo.value);
    f.append("ouc", outOfColombo.value);
    f.append("d", Description.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {

        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText; 
            if (t == "success") {
                window.location = "stockManagement.php";
            } else {
                alert(t);
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: t,
                    footer: '<a href="#">Why do I have this issue?</a>'
                });
            }
        }
    }

    r.open("POST", "updateProductProcess.php", true);
    r.send(f);

}

function printDiv() {
    var orginalContent = document.body.innerHTML;
    var printarea = document.getElementById("printArea").innerHTML;

    document.body.innerHTML = printarea;
    window.print();

    document.body.innerHTML = orginalContent;
}

function ShowAdvanceSearch() {
    window.location = "advanceSearch.php";
}

function loadProduct(x) {

    var page = x;

    var f = new FormData();
    f.append("p", page);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);

            document.getElementById("productLoad").innerHTML = t;
        }
    }

    r.open("POST", "loadProductProcess.php", true);
    r.send(f);
}

function searchProduct(y) {
    var page = y;
    var cakeName = document.getElementById("cakeName");

    var f = new FormData();
    f.append("p", page);
    f.append("cname", cakeName.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);

            document.getElementById("productLoad").innerHTML = t;
        }
    }

    r.open("POST", "searchProductProcess.php", true);
    r.send(f);

}

function advanceSearch(x) {
    var page = x;
    var category = document.getElementById("cat");
    var Flavor = document.getElementById("fl");
    var Shape = document.getElementById("sh");
    var max = document.getElementById("map");
    var min = document.getElementById("mip");

    var f = new FormData();
    f.append("p", page);
    f.append("c", category.value);
    f.append("f", Flavor.value);
    f.append("s", Shape.value);
    f.append("max", max.value);
    f.append("min", min.value);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            // alert(t);

            document.getElementById("advancedSearchResult").innerHTML = t;
        }
    }

    r.open("POST", "advanceSearchProcess.php", true);
    r.send(f);
}

var bm;
function forgotPassword() {
    var email = document.getElementById("email");

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t = "success") {

                alert("Verification code has sent to your Email. Please check your inbox.")
                var m = document.getElementById("forgotPasswordModal");
                bm = new bootstrap.Modal(m);
                bm.show();
            } else {
                alert(t);
            }
        }

    }

    r.open("GET", "fogotPasswordProcess.php?e=" + email.value, true);

    r.send();

}

function resetPassword() {
    var email = document.getElementById("email");
    var np = document.getElementById("np");
    var rnp = document.getElementById("rnp");
    var vc = document.getElementById("vcode");


    var f = new FormData();

    f.append("e", email.value);
    f.append("np", np.value);
    f.append("rnp", rnp.value);
    f.append("vc", vc.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            if (t == "success") {
                bm.hide();
                alert("your password has been uploaded");
                window.location.reload();
            } else {
                alert(t);
            }
        }
    }


    r.open("POST", "resetPasswordProcess.php", true);
    r.send(f);
}

function addtoCart(a) {
    var pId = a;
    var qty = document.getElementById("qty");

    if (qty.value > 0) {
        var f = new FormData();
        f.append("p", pId);
        f.append("q", qty.value);


        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                // alert(response);
                swal("Nice Choice!", response, "success");
                qty.value = "";

            }
        };

        request.open("POST", "addtoCartProcess.php", true);
        request.send(f);

    } else {
        alert("Please enter quantity");
    }


}

function incrementCartQty(x) {

    var cartId = x;
    var qty = document.getElementById("qty" + x);
    var newQty = parseInt(qty.value) + 1;

    // alert(newQty);

    var f = new FormData();
    f.append("c", cartId);
    f.append("q", newQty);


    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            // alert(response);
            if (response == "Success") {
                qty.value = parseInt(qty.value) + 1;
                reLoad();
            } else {
                alert(response);
            }

        }
    };

    request.open("POST", "updateCartQtyProcess.php", true);
    request.send(f);

}

function decrementCartQty(x) {
    var cartId = x;
    var qty = document.getElementById("qty" + x);
    var newQty = parseInt(qty.value) - 1;

    // alert(newQty);

    var f = new FormData();
    f.append("c", cartId);
    f.append("q", newQty);

    if (newQty > 0) {

        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                // alert(response);
                if (response == "Success") {
                    qty.value = parseInt(qty.value) - 1;
                    reLoad();
                } else {
                    alert(response);
                }

            }
        };

        request.open("POST", "updateCartQtyProcess.php", true);
        request.send(f);

    }

}

function removeCart(y) {
    if (confirm("Are you sure deleting this item?")) {

        var f = new FormData();
        f.append("c", y);


        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                alert(response);
                reLoad();
            }
        };

        request.open("POST", "removeCartProcess.php", true);
        request.send(f);

    }

}

function signOut() {
    var r = new XMLHttpRequest();

    r.onreadystatechange = function () {
        if (r.readyState == 4 && r.status == 200) {
            var t = r.responseText;
            alert(t);
            reLoad();
        }
    }

    r.open("POST", "signOutProcess.php", true);
    r.send();
}

function checkOut() {
    // alert("ok");

    var f = new FormData();
    f.append("cart", true);


    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            // alert(response);
            var payment = JSON.parse(response);
            doCheckout(payment, "checkoutProces.php");

        }
    };

    request.open("POST", "paymentProcess.php", true);
    request.send(f);
}

function doCheckout(payment, path) {

    // Payment completed. It can be a successful failure.
    payhere.onCompleted = function onCompleted(orderId) {
        console.log("Payment completed. OrderID:" + orderId);
        // Note: validate the payment and show success or failure page to the customer

        var f = new FormData();
        f.append("payment", JSON.stringify(payment));

        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                // alert(response);
                var order = JSON.parse(response);

                if (order.resp == "Success") {
                    //reload();
                    window.location = "invoice.php?orderId=" + order.order_id;
                } else {
                    alert(response);
                }

            }
        };

        request.open("POST", path, true);
        request.send(f);

    };

    // Payment window closed
    payhere.onDismissed = function onDismissed() {
        // Note: Prompt user to pay again or show an error page
        console.log("Payment dismissed");
    };

    // Error occurred
    payhere.onError = function onError(error) {
        // Note: show an error page
        console.log("Error:" + error);
    };

    // Show the payhere.js popup, when "PayHere Pay" is clicked
    // document.getElementById('payhere-payment').onclick = function (e) {
    payhere.startPayment(payment);
    // };
}

function buyNow(product_id) {
    if (qty.value > 0) {
        var f = new FormData();
        f.append("cart", false);
        f.append("pId", product_id);
        f.append("qty", qty.value);

        var request = new XMLHttpRequest();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                var response = request.responseText;
                // alert(response);
                var payment = JSON.parse(response);
                payment.product_id = product_id;
                payment.qty = qty.value;
                doCheckout(payment, "buynowProcess.php");

            }
        };

        request.open("POST", "paymentProcess.php", true);
        request.send(f);

    } else {
        alert("Please enter valid quantity");
    }


}

function loadChart() {
    var ctx = document.getElementById('myChart');

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 & request.status == 200) {
            var response = request.responseText;
            //alert(response);
            var data = JSON.parse(response);

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: '# of Votes',
                        data: data.data,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    };

    request.open("POST", "loadChartProcess.php", true);
    request.send();
}

function profileUpdate(){
    var fname = document.getElementById("fn");
    var lname = document.getElementById("ln");
    var email = document.getElementById("e");
    var userName = document.getElementById("us");
    var mobile = document.getElementById("m");
    var no = document.getElementById("no");
    var line1 = document.getElementById("l01");
    var line2 = document.getElementById("l02");

    var f = new FormData();
    f.append("f", fname.value);
    f.append("l", lname.value);
    f.append("e", email.value);
    f.append("u",userName.value);
    f.append("m", mobile.value);
    f.append("n", no.value);
    f.append("l1", line1.value);
    f.append("l2", line2.value);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            alert(response);
            // reload();

        }
    };

    request.open("POST", "updateUserProcess.php", true);
    request.send(f);
}

function uploadImg() {
  
    var img = document.getElementById("imgUploader");

    var f = new FormData();
    f.append("i", img.files[0]);

    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {
            var response = request.responseText;
            // alert(response);
            if (response == "empty") {
                alert("Please select your Profile Image");
            } else {
                document.getElementById("i").src = response;
                img.value = "";
            }

        }
    };

    request.open("POST", "profileImgUploadProcess.php", true);
    request.send(f);

}

