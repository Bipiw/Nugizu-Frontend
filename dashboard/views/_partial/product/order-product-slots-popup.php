<?php
$slots = "";
if (!empty($bookedSlots['booked_slots'])) {
    $groupedSlots = [];

    foreach ($bookedSlots['booked_slots'] as $slot) {
        $date = $slot['opbs_date'];
        $timeRange = date('H:i', strtotime($slot['opbs_time_from'])) . ' - ' . date('H:i', strtotime($slot['opbs_time_to']));
        $groupedSlots[$date][] = $timeRange;
    }

    $slots = '';
    foreach ($groupedSlots as $date => $timeRanges) {
        $slots .= '<div class="booked-slotes-popover-item">';
        $slots .= '<span class="key">' . date('d M Y', strtotime($date)) . '</span>';
        $slots .= '<span class="value">';
        foreach ($timeRanges as $val) {
            $slots .= '<span class="time"> ' . $val . '</span>';
        }
        $slots .= '</span>';
        $slots .= '</div>';
    }

    echo '<div class="dropdown"> <button type="button" class="link link-underline link-brand" id="dropdownMenuButton"               
                type="button" data-bs-toggle="dropdown"  aria-expanded="false" data-bs-auto-close="outside">
    ' . Labels::getLabel("LBL_BOOKED_SLOTS") . '(' . $order['op_qty'] . ')<svg class="svg" width="16" height="16"
        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
        <path fill="none" d="M0 0h24v24H0z"></path>
        <path
            d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z">
        </path>
    </svg>
</button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" id="quantity-' . $order['op_qty'] . '">
            <div class="booked-slotes">
                <div class="booked-slotes-head">
                    <h6 class="h6">' . Labels::getLabel('LBL_SLOTS:') . '</h6>
                </div>
                <div class="booked-slotes-body">
                    <div class="booked-slotes-popover">
                        ' . $slots . '
                    </div>
                </div>
            </div>
        </div></div>';
}
?>
<script>
    $(function () {
        new bootstrap.Dropdown(document.getElementById("dropdownMenuButton"), {
            boundary: document.querySelector("body"),
            popperConfig: function (defaultBsPopperConfig) {
                return {
                    ...defaultBsPopperConfig,
                    strategy: "fixed"
                };
            }
        });
    });
</script>