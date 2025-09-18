$(function () {
	$(document).ready(function () {
		var type = $('input[name="fulfillment_type"]:checked').val();
		if ('undefined' == typeof type) {
			type = 2;
		}
		listCartProducts(type);
	});
});
(function () {
	listCartProducts = function (fulfilmentType = 2) {
		if (true === isAjaxRunning) { return; }
		$('input[name="fulfillment_type"]:checked').prop('checked', false);
		$('input[name="fulfillment_type"][value="' + fulfilmentType + '"]').prop('checked', true);
		$('.tabLabelJs.is-active').removeClass('is-active');
		$('.tabLabelJs-' + fulfilmentType).addClass('is-active');

		$('#cartList').prepend(fcom.getLoader());
		fcom.ajax(fcom.makeUrl('Cart', 'listing', [fulfilmentType]), '', function (res) {
			fcom.removeLoader();
			var json = $.parseJSON(res);
			if (json.hasPhysicalProduct == false) {
				$("#js-shiporpickup").hide();
			} else {
				if ($("#js-shiporpickup").length) {
					$("#js-shiporpickup").show();
				} else {
					location.reload();
				}
			}

			if (json.cartProductsCount == 0) {
				$("#js-cart-listing").html(json.html);
			} else {
				$("#cartList").html(json.html);
				getCartFinancialSummary(fulfilmentType);
			}

			if (json.shipProductsCount == 0) {
				$("#shipping").prop("disabled", true).next('label').addClass("disabled").parent().attr("onclick", null);
			} else {
				$("#shipping").prop("disabled", false).next('label').removeClass("disabled").parent().attr("onclick", "listCartProducts(2)");
			}

			if (json.pickUpProductsCount == 0) {
				$("#pickup").prop("disabled", true).next('label').addClass("disabled").parent().attr("onclick", null);
			} else {
				$("#pickup").prop("disabled", false).next('label').removeClass("disabled").parent().attr("onclick", "listCartProducts(1)");
			}

			if (json.instantProductsCount == 0) {
				$("#instantShipping").prop("disabled", true).next('label').addClass("disabled").parent().attr("onclick", null);
			} else {
				$("#instantShipping").prop("disabled", false).next('label').removeClass("disabled").parent().attr("onclick", "listCartProducts(3)");
			}
		});
	};

	getPromoCode = function () {
		fcom.updateWithAjax(fcom.makeUrl('Checkout', "getCoupons"), '', function (res) {
			fcom.removeLoader();
			$.ykmodal(res.html, true);
		});
	};

	triggerApplyCoupon = function (coupon_code) {
		$(".couponCodeJs").val(coupon_code);
		applyPromoCode(document.frmPromoCoupons);
		return false;
	};

	applyPromoCode = function (frm) {
		if (!$(frm).validate()) { return };
		if ('undefined' == typeof frm.coupon_code.value || '' == frm.coupon_code.value) { return; }
		var data = fcom.frmData(frm);
		$("#js-cartFinancialSummary").prepend(fcom.getLoader());
		fcom.updateWithAjax(fcom.makeUrl('Cart', 'applyPromoCode'), data, function (res) {
			fcom.removeLoader();
			fcom.closeProcessing();
			listCartProducts($('input[name="fulfillment_type"]:checked').val());
			$.ykmodal.close();
		});
	};

	goToCheckout = function () {
		var type = $('input[name="fulfillment_type"]:checked').val();
		var data = "type=" + type;
		fcom.updateWithAjax(fcom.makeUrl('Cart', 'setCartCheckoutType'), data, function (ans) {
			fcom.removeLoader();
			if (isUserLogged() == 0) {
				loginPopUpBox(true);
				return false;
			}
			document.location.href = fcom.makeUrl('Checkout');
		});
	};

	removePromoCode = function () {
		$("#js-cartFinancialSummary").prepend(fcom.getLoader());
		fcom.updateWithAjax(fcom.makeUrl('Cart', 'removePromoCode'), '', function (res) {
			fcom.removeLoader();
			listCartProducts($('input[name="fulfillment_type"]:checked').val());
		});
	};

	moveToWishlist = function (selprod_id, event, key) {
		event.stopPropagation();
		fcom.updateWithAjax(fcom.makeUrl('Account', 'moveToWishList', [selprod_id], siteConstants.webroot_dashboard), '', function (resp) {
			removeFromCart(key);
		});
	};

	addToFavourite = function (key, selProdId) {
		fcom.updateWithAjax(fcom.makeUrl('Account', 'markAsFavorite', [selProdId], siteConstants.webroot_dashboard), '', function (ans) {
			fcom.removeLoader();
			if (ans.status) {
				removeFromCart(key);
			}
		});
	};

	moveToSaveForLater = function (key, selProdId, fulfilmentType) {
		if(fulfilmentType == 1) {
			let physicalProdCount = $(".list-cart button[data-product-type='1']").length;
			console.log(physicalProdCount);
			if (physicalProdCount > 0) {
				let $cartItem = $(".list-cart-item." + key);
				let clickedProductType = $cartItem.find("[data-product-type]").data("product-type");

				if (physicalProdCount === 1 && clickedProductType == 1) {
					fulfilmentType = 2;
				}
			}
		}

		$('#cartList').prepend(fcom.getLoader());
		fcom.updateWithAjax(fcom.makeUrl('Account', 'moveToSaveForLater', [selProdId], siteConstants.webroot_dashboard), '', function (ans) {
			fcom.removeLoader();
			if (ans.status) {
				listCartProducts(fulfilmentType);
				fcom.displaySuccessMessage(langLbl.MovedSuccessfully);
			}
		});
	};

	removeFromWishlist = function (selprod_id, wish_list_id, event) {
		if (!confirm(langLbl.confirmRemoveCart)) { return false; };
		addRemoveWishListProduct(selprod_id, wish_list_id, event);
	};

	moveToCart = function (selprod_id, wish_list_id, event, fulfilmentType) {
		$('#cartList').prepend(fcom.getLoader());
		var data = 'selprod_id[0]=' + selprod_id;
		fcom.updateWithAjax(fcom.makeUrl('cart', 'addSelectedToCart'), data, function (ans) {
			fcom.removeLoader();
			addRemoveWishListProduct(selprod_id, wish_list_id, event);
			cart.loadCartSummary();
			setTimeout(function () {
				listCartProducts(fulfilmentType);
				if (1 > $("#cartList").length) {
					location.reload();
				}
			}, 1000);
		});
	};

	removeNotAvailableProducts = function (currentFulfillmentType) {
		if (confirm(langLbl.confirmRemoveFromCart)) {
			fcom.updateWithAjax(fcom.makeUrl('Cart', 'removeNotAvailableProducts', [currentFulfillmentType]), '', function (ans) {
				fcom.removeLoader();
				listCartProducts(currentFulfillmentType);
				cart.loadCartSummary();
			});
		}
	}

	setCheckoutType = function (type) {
		var data = "type=" + type;
		fcom.updateWithAjax(fcom.makeUrl('Cart', 'setCartCheckoutType'), data, function (ans) {
			fcom.removeLoader();
			if (isUserLogged() == 0) {
				loginPopUpBox(true);
				return false;
			}
			document.location.href = fcom.makeUrl('Checkout');
		});
	}

	displaySlots = function (shopId, prodType, code) {
		fcom.displayProcessing();
		var slotId = $(".js-slot-id" + code).val();
		var data = "shopId=" + shopId + "&slotId=" + slotId + '&code=' + code + '&prodType=' + prodType;
		fcom.ajax(
			fcom.makeUrl("Products", "getAvailabilitySlots"), data,
			function (rsp) {
				$.ykmsg.close();
				$.ykmodal(rsp, true, 'modal-lg');
			}
		);
	};

	getCartFinancialSummary = function (type) {
		$("#js-cartFinancialSummary").prepend(fcom.getLoader());
		fcom.ajax(fcom.makeUrl('Cart', 'getCartFinancialSummary', [type]), '', function (res) {
			$("#js-cartFinancialSummary").hide().html(res).fadeIn();
			fcom.removeLoader();
		});
	}

	scrollToPriceSummary = function (type) {
		$('html, body').animate({
			scrollTop: ($("#sticky-summary").offset().top - $("#header").outerHeight())
		}, 'slow');
	}

})();
