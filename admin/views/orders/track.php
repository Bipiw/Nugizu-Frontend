<?php defined('SYSTEM_INIT') or die('Invalid Usage.'); ?>
<main class="main">
    <div class="container">
        <?php $this->includeTemplate('_partial/header/header-breadcrumb.php', [], false); ?>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-head">
                        <div class="card-head-label">
                            <h3 class="card-head-title">
                                <a class="btn-back" href="<?php echo UrlHelper::generateUrl('Orders', 'view', [$row['order_id']]); ?>">
                                    <svg class="svg" width="24" height="24">
                                        <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite-actions.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#back">
                                        </use>
                                    </svg>
                                </a>
                                <?php echo Labels::getLabel('LBL_TRACK_ORDER', $siteLangId); ?>
                            </h3>
                        </div>
                    </div>
                    <div class="card-body pb-lg-0">
                        <div class="row ">
                            <div class="col-auto">
                                <ul class="list-stats list-track">
                                    <li class="list-stats-item list-track-item">
                                        <i class="list-track-icon shop">
                                            <svg class="svg" width="18" height="18">
                                                <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#shop">
                                                </use>
                                            </svg>
                                        </i>
                                        <span class="label"><?php echo Labels::getLabel('LBL_SHOP_PICKUP_ADDRESS', $siteLangId); ?></span>
                                        <span class="value">
                                            <?php
                                            $shopAddress = [];
                                            if (!empty($row['shop_address_line_1'])) {
                                                $shopAddress[] = $row['shop_address_line_1'];
                                            }
                                            if (!empty($row['shop_address_line_2'])) {
                                                $shopAddress[] = $row['shop_address_line_2'];
                                            }
                                            if (!empty($row['shop_city'])) {
                                                $shopAddress[] = $row['shop_city'];
                                            }
                                            if (!empty($row['shop_state'])) {
                                                $shopAddress[] = $row['shop_state'];
                                            }
                                            if (!empty($row['shop_country'])) {
                                                $shopAddress[] = $row['shop_country'];
                                            }
                                            if (!empty($row['shop_postalcode'])) {
                                                $shopAddress[] = $row['shop_postalcode'];
                                            }
                                            echo implode(', ', $shopAddress);
                                            ?>
                                        </span>
                                    </li>
                                    <li class="list-stats-item  list-track-item">
                                        <i class="list-track-icon home">
                                            <svg class="svg" width="18" height="18">
                                                <use xlink:href="<?php echo CONF_WEBROOT_URL; ?>images/retina/sprite.svg<?php echo AttachedFile::setTimeParam(RELEASE_DATE); ?>#home">
                                                </use>
                                            </svg>
                                        </i>
                                        <span class="label"><?php echo Labels::getLabel('LBL_DELIVERY_ADDRESS', $siteLangId); ?></span>
                                        <span class="value">
                                            <?php
                                            $deliveryAddress = [];
                                            if (!empty($row['oua_address1'])) {
                                                $deliveryAddress[] = $row['oua_address1'];
                                            }
                                            if (!empty($row['oua_address2'])) {
                                                $deliveryAddress[] = $row['oua_address2'];
                                            }
                                            if (!empty($row['oua_city'])) {
                                                $deliveryAddress[] = $row['oua_city'];
                                            }
                                            if (!empty($row['oua_state'])) {
                                                $deliveryAddress[] = $row['oua_state'];
                                            }
                                            if (!empty($row['oua_country'])) {
                                                $deliveryAddress[] = $row['oua_country'];
                                            }
                                            if (!empty($row['oua_zip'])) {
                                                $deliveryAddress[] = $row['oua_zip'];
                                            }
                                            echo implode(', ', $deliveryAddress);
                                            ?>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col offset-lg-2">
                                <ul class="list-stats list-stats-double">
                                    <li class="list-stats-item">
                                        <span class="label"><?php echo Labels::getLabel('LBL_ORDER', $siteLangId); ?></span>
                                        <span class="value"><?php echo $row['os_invoice_number']; ?></span>
                                    </li>
                                    <li class="list-stats-item">
                                        <span class="label"><?php echo Labels::getLabel('LBL_SHOP_NAME', $siteLangId); ?></span>
                                        <span class="value"><?php echo $row['op_shop_name']; ?></span>
                                    </li>
                                    <li class="list-stats-item">
                                        <span class="label"><?php echo Labels::getLabel('LBL_DELIVERY_STAFF', $siteLangId); ?></span>
                                        <span class="value"><?php echo $row['delivery_staff_name']; ?></span>
                                    </li>
                                    <li class="list-stats-item">
                                        <span class="label"><?php echo Labels::getLabel('LBL_DELIVERY_STAFF_PHONE', $siteLangId); ?></span>
                                        <span class="value"><?php echo ValidateElement::formatDialCode($row['delivery_staff_dcode']) . $row['delivery_staff_phone']; ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="divider m-0"></div>
                    <div class="card-body p-0">
                        <div class="tracking-map">
                            <div class="tracking-map-placeholder">
                                <div class="tracking-map-location-map" id="map"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    var map;
    let directionsService;
    let directionsRenderer;
    let truckMarker;
    let routePath;
    let truckCoords = []; // To store the coordinates of the truck
    let sourceMarker, destinationMarker;
    let animationInterval;

    // Define the source and destination
    const source = {
        lat: <?php echo $row['shop_lat']; ?>,
        lng: <?php echo $row['shop_lng']; ?>
    };
    const destination = {
        lat: <?php echo $row['oua_lat']; ?>,
        lng: <?php echo $row['oua_lng']; ?>
    };

    function track() {
        // Initialize the map
        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 14,
            center: source,
        });

        directionsService = new google.maps.DirectionsService();
        directionsRenderer = new google.maps.DirectionsRenderer({
            map: map,
            suppressMarkers: true
        });

        // Create route
        createRoute(source, destination);
    }

    function createRoute(source, destination) {
        const request = {
            origin: source,
            destination: destination,
            travelMode: 'DRIVING'
        };

        directionsService.route(request, (result, status) => {
            if (status === 'OK') {
                directionsRenderer.setDirections(result);

                // Initialize source marker (store)
                if (sourceMarker) {
                    sourceMarker.setMap(null); // Remove previous marker if it exists
                }

                sourceMarker = new google.maps.Marker({
                    position: source,
                    map: map,
                    icon: {
                        url: "<?php echo CONF_WEBROOT_FRONT_URL; ?>images/store.svg",
                        scaledSize: new google.maps.Size(32, 32)
                    }
                });

                // Initialize destination marker (home)
                if (destinationMarker) {
                    destinationMarker.setMap(null); // Remove previous marker if it exists
                }
                destinationMarker = new google.maps.Marker({
                    position: destination,
                    map: map,
                    icon: {
                        url: "<?php echo CONF_WEBROOT_FRONT_URL; ?>images/home.svg",
                        scaledSize: new google.maps.Size(32, 32)
                    }
                });

                // Initialize truck marker at the source position
                if (truckMarker) {
                    truckMarker.setMap(null); // Remove previous marker if it exists
                }
                truckMarker = new google.maps.Marker({
                    position: source,
                    map: map,
                    icon: {
                        url: "<?php echo CONF_WEBROOT_FRONT_URL; ?>images/truck.svg",
                        scaledSize: new google.maps.Size(32, 32)
                    }
                });

                // Simulate receiving new coordinates
                calcRoute();
            } else {
                console.error("Directions request failed due to: " + status);
            }
        });
    }

    var timer = 5000;
    var i = 1;
    var lastRecord = '';

    function calcRoute() {
        fcom.ajax(fcom.makeUrl('Orders', 'getCoordinates', ['<?php echo $row['os_id']; ?>']), '', function(res) {
            var lat = res.lat
            var lng = res.lng;
            if (lastRecord == lat + '-' + lng) {
                lat = lng = '';
            }

            if (('' == lat || '' == lng) && i <= 5) {
                i++;
                timer += timer;
                setTimeout(calcRoute, timer);
            } else if ('' != lat && '' != lng) {
                lastRecord = lat + '-' + lng;
                updateTruckPosition(lat, lng);
                i = 1;
                timer = 5000;
                setTimeout(calcRoute, timer);
            }
        }, {
            fOutMode: 'json'
        });
    }

    function updateTruckPosition(lat, lng) {
        if (animationInterval) {
            clearInterval(animationInterval);
        }

        const startPosition = truckMarker.getPosition();
        const endPosition = new google.maps.LatLng(lat, lng);
        const heading = google.maps.geometry.spherical.computeHeading(startPosition, endPosition);

        let step = 0;
        const numSteps = 100; // Number of steps for smooth transition
        const timePerStep = 10; // Time per step in milliseconds

        animationInterval = setInterval(() => {
            step += 1;
            if (step > numSteps) {
                clearInterval(animationInterval);
                return;
            }

            const lat = google.maps.geometry.spherical.interpolate(startPosition, endPosition, step / numSteps).lat();
            const lng = google.maps.geometry.spherical.interpolate(startPosition, endPosition, step / numSteps).lng();
            const newLatLng = new google.maps.LatLng(lat, lng);

            truckMarker.setPosition(newLatLng);
            const icon = {
                url: "<?php echo CONF_WEBROOT_FRONT_URL; ?>images/truck.sv", // URL of the icon image
                scaledSize: new google.maps.Size(32, 32),
                anchor: new google.maps.Point(16, 16)
            };

            truckMarker.setIcon(icon);

            // Move the truck marker to the new position
            truckMarker.setPosition(newLatLng);

            updateRoute({
                lat: lat,
                lng: lng
            });
        }, timePerStep);
    }

    function updateRoute(markerPosition) {
        directionsService.route({
                origin: source,
                destination: destination,
                waypoints: [{
                    location: markerPosition,
                    stopover: true
                }],
                travelMode: google.maps.TravelMode.DRIVING
            },
            (response, status) => {
                if (status === "OK") {
                    directionsRenderer.setDirections(response);
                } else {
                    console.log("Directions request failed due to " + status);
                }
            }
        );
    }

    // Initialize the map
    $(window).on('load', function() {
        track();
    });
</script>