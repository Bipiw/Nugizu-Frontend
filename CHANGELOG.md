# Multivendor - Released Version : RV-10.1.0
> IOS/Android Buyer APP version : 2.0.1
> System API version : 2.3

## Enhancements:
    Task-116794 delivery user management.
    Task-116743 Delivery Slots & Fees Management.

## New Features : 
    - Maintain Single seller products to buyer cart.
    - Collect customer comments on order product while checkout.
    - Hide product variants and merge product catalog and inventory form.
    - Product type as a service is added under product type.
    - Gift card feature added for buyers.
    - Orders live tracking for instant delivery.
    - Otp verification for instant delivery.

## Known Issues and Problems :

    - Following is a list of known errors that don’t have a workaround. These issues will be fixed in the subsequent release. 
        - Change in minimum selling price when reconfigured by Admin
        - Safari and IE 11 do not support our CSS. More info can be found at https://developer.microsoft.com/en-us/microsoft-edge/platform/status/csslevel3attrfunction/
        - System does not support Zero decimal currency while checking out with stripe
## Enhancements:
    - Load all categories on ajax call instead of page load.
    - Performance optimization to handle product ratings.
    - Geo location popup at the header section.
    - Language and currency selection via popup.
    - Displayed review images at the top of reviews list.
    - Performance optimization ar admin end, product search, filters and collections list.
    - Upgraded paypal payment library deprecated code.
    
## Hit URL:
    - admin/patch-update/updateProductRating  

## Bug Fixes:
    - Bug-074802 - Omise Payment gateway deprecated issue.
    - Bug-076133 - Stripe payment gateway functionality upgrade
    - Bug-076193 - The unlimited plan validity expires after 24 hours.
    - Bug-076198 - Unable to save downloadable file on new digital product.
    - Bug-077681 - The user can download the preview files but not able to preview within the system.
    - Bug-078138 - Product setup page gets distorted when the admin tries to paste the content in CMS editor (Firefox)
    - Bug-076927 - The shipping charges get refunded to the buyer even if the admin disabled return shipping charges to the customer setting
    - Bug-080244 - Error occur on the My Offers page on the buyer dashboard in Arabic language.
    - Bug-079388 - "Pay At Store" not working.
    - Bug-072665 - Product specification special character issue
    - Bug-084657 - User is unable to add inventory for services.
    - Bug-083721 - Depraction appears when the guest user tries to place a GDPRrequest
    - Bug-083863 - A fatal error occurs when the admin enables the Payout settings in the production mode.
    - Bug-084137 - Please remove the duplicity in the settings
    - Bug-084136 - Need to remove Brand parameters from Inventory Missing Info when linking brand with the catalog is not mandatory
    - Bug-085068 - cancellation is not working properly if strpe connect is on
    - Bug-085143 - 404 on the product details page when the new user creates a product.
    - Bug-085699 - Distance Based Delivery: The error occurs when the seller tries to change the shop location
    - Bug-085601 - Distance-Based Delivery: A warning appears in the console when the guest user tries to place an order
    - Bug-086621 - Order status update form should be refreshed once the order is marked as delivered

    - Bug-085143 - 404 on the product details page when the new user creates a product.
    - Bug-085068 - cancellation is not working properly if stripe connect is on.
    - Bug-086044 - Branch 1: The image added in the review also appears in the product images gallery.
    - Bug-086039 - Branch 1: Admin sellers should not be able to add Volume discounts for services.
    - Bug-086030 - Branch 1: Order status changed to Paid if admin approves any transaction of less amount than the order amount.
    - Bug-086026 - Delivery Address field appears on the service order details page if ordered with physical products.
    - Bug-086006 - Branch 1: The deleted file also appears again if the user adds a new product with the same details as the deleted one.
    - Bug-086054 - 'Share and earn' page vibrates or shakes while scrolling
    - Bug-085928 - RTL >> 'Product Listing' Page Appears in English When Buyer Has Selected Arabic Language
    - Bug-085916 - RTL >> Issue on 'Inventory setup form
    - Bug-085851 - Deprecation appears on the reviews listing page on the front end.
    - Bug-085849 - Suggestion listing does not appear in the location popup on the homepage
    - Bug-085923 - "Without product variant" seller inventory listing still appears
    - Bug-085914 - A fatal error occurs on the checkout page when the admin enables the shipping plugin
    - Bug-085880 - Seller-added pickup address is visible on the checkout page even if shipped by admin only setting is enabled
    - Bug-085921 - Without product variants >> minimum selling price language label should be managebale for both conditions
    - Bug-085951 - Admin's default order-level shipping profile should get linked with seller products when "Shipped by admin" setting is enabled.
    - Bug-086019 - Suggestion >> The currently selected tab is not visually highlighted
    - Bug-085989 - Responsive >> Issue on sub modules of 'Reports' module
    - Bug-085957 - Branch 1 RTL >> Issues on ' Order Invoice' page on both buyer and seller end
    - Bug-085899 - Branch 1 RTL >> Month navigation icon on calendar does not appear in correct direction
    - Bug-086546 - Branch 1: The link product variant option should not appear on the Ribbons and Badges
    - Bug-086545 - Branch 1: An error occurs when the seller tries to purchase the subscription package.
    - Bug-086512 - Branch 1: The reviews link appears on the product details page when the admin disables the reviews on the product
    - Bug-086506 - Branch 1: Change email requested email being sent to the new email address added by the user
    - Bug-086504 - Branch 1: An error occurs when the user tries to place an order using the COD payment method
    - Bug-086501 - Branch 1: An invalid email address error occurs when the user tries to make payment with the Stripe payment method
    - Bug-086529 - Branch 1: Issue in the order calculations when price inclusive of tax setting is On
    - Bug-086389 - Dropdown options are not properly aligned for few fields on 'Inventory setup' form
    - Bug-086387 - The 'Edit' and 'Remove' buttons are not properly aligned for the added address in the 'Delivery Address' panel on the 'Checkout' page.
    - Bug-086333 - Without option variant >> Seller is allowed to submit the request for master product.
    - Bug-086326 - Branch 1: UI issue on the review status update drawer
    - Bug-086310 - Branch 1: Seller is not able to mark the service order as delivered.
    - Bug-085909 - Branch 1 RTL >> Seller is not able to add inventory of the product
    - Bug-086853 - Error message appears when the user opens the shop reviews page
    - Bug-086840 - The error occurs when the user clicks on the save button without adding details on the tax structure setup popup
    - Bug-086940 - The seller is redirected to the inventory listing by Clicking on shop inventory link from the header menu
    - Bug-085674 - Distance-based Delivery: Same category listing appears multiple times in the categories collection on the homepage
    - Bug-087073 - The content issue in the email change request email.
    - Bug-087200 - partial payment is not working with wallet + stripe
    - Bug-086479 - sender email should also be visible to receiver and admin.
    - Bug-087199 - Debit entry content need to be upadated
    - Bug-087215 - The user's phone number is missing in the GDPR request for the user registered with a phone number only
    - Bug-087213 - A warning appears when the user tries to place a pickup order in Arabic
    - Bug-087210 - The phone number direction is not correct in the RTL on the seller registration page
    - Bug-087591 - Missing payment info when user make payment using Wallet + bank transfer payment method
    - Bug-087597 - Custom product request button should not appear on the seller end
    - Bug-087617 - Branch 1 + RFQ >> Deprecation appears on the return request details page when no data is added for that language
    - Bug-087616 - RFQ + Branch 1>> A Fatal error occurs when the admin clicks on the view icon on the order details page
    - Bug-087607 - Order ID missing in the email subject for the bank transaction request notification
    - Bug-087602 - Branch 1>> The Categories filters are not working on the shop details page
    - Bug-086852 - Branch 1 >> RTL >> Product description field appears on the product details page even if no details are added in the description.
    - Bug-087648 - Deprecation appears on the product details page
    - Bug-087664 - Error message appears when the buyer reports spam to any shop
    - Bug-087684 - The default comment appearing on the status change is incorrect for the service product
    - Bug-087658 - <<Branch 1>> The master product requested by any seller appears in the My Product after approval instead of the marketplace products listing
    - Bug-087657 - << Branch 1 >> UI issue on the master product request setup form
    - Bug-085657 - Distance-Based Delivery: The buyer can order instant delivery products with the Pickup fulfillment method
    - Bug-085610 - Distance Based Delivery: Suggestion: The assign staff button should appear disabled if the delivery user is assigned OR change the label to View assigned staff if assigned
    - Bug-085573 - Distance-Based Delivery: The fulfillment type in Delivery options for the instant delivery of products is incorrect on the product details page
    - Bug-085581 - Distance-based Delivery: UI issue in the status history section on the order details page at the seller end
    - Bug-085568 - Distance-based delivery: The admin/seller can add the delivery radius value to zero
    - Bug-085530 - Distance Base delivery: The product is not available for shipping error occurs on the checkout page for seller-added products
    - Bug-087847 - Distance base Delivery>> Nothing happens by clicking on the remove icon on the delivery staff registration page
    - Bug-087845 - <<Distance base Delivery>> Distance unit is not the same on the Settings and shipping profile setup page
    - Bug-085517 - Distance-based delivery: Issue in the delivery speed field on inventory setup when the ship-by-shop-only setting is off.
    - Bug-087959 - <<Delivery>> DOB calender is not working properly on the delivery staff registeration form
    - Bug-087987 - <<Delivery>>Shipping profile binding have an issue
    - Bug-087976 - Multiple issues on the order details page on the seller's end
    - Bug-087966 - Pickup slots are missing on the order details page
    - Bug-087973 - Default location is not getting fetched properly on the delivery registeration page and Delivery setting module.
    - Bug-087970 - Duplicate emails get triggered in case of delivery sign up
    - Bug-087968 - Sign up as delivery staff not working as required
    - Bug-088050 - Suggestion: To display the unit value for which the conditions are added on the shipping profile setup page
    - Bug-088048 - Suggestion: The currency symbol or code is missing with the amount on the delivery settings on admin and seller
    - Bug-087964 - <<Delivery>> Map address selection is not in sync between admin and delivery staff
    - Bug-088079 - Image upload is not working on the category and brand setup form
    - Bug-088071 - <<Delivery>> The delivery speed field is missing on the product setup form
    - Bug-087917 - <<Distance base Delivery>> The error occurs on the payment page when the delivery user tries to add money to the wallet
    - Bug-087915 - << Distance Base Delivery>> The select current location button is not working on the Delivery settings page on the driver dashboard
    - Bug-087912 - Digital checkout is not working properly
    - Bug-088256 - Shipping selection option not coming when user move the save later producty into the cart
    - Bug-087897 - << Distance Base Delivery>> A fatal error occurs when the buyer tries to place a COD order
    - Bug-087874 - It creates a invalid duplicate entry in PIckup chekout
    - Bug-087924 - << Distance base Delivery>> The cancellation age field is missing on the inventory setup form for the service product