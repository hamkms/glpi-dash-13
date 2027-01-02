(function ($) {
    'use strict';

$(document).ready(function() {
    // keep widgets ordered
    keepWidgetOrdered();

    // hide localstored hidden widgets
    keepWidgetHidden();
});

/**
 * Adds jQuery UI sortable portlet functionality to widgets
 *
 *
 */

$( "#widgets" ).sortable({
      handle: ".widget-header",
      cancel: "#filter-ps",
      cursor: "move",
      opacity: 0.7,
      scrollSensitivity:10,
      tolerance: 'pointer',
      stop: function(event, ui) {
            // save widget order in localStorage
            var newOrder = new Array();
            $('#widgets .widget').each(function() {
                newOrder.push($(this).attr("id"));
            });
            localStorage.setItem('positions', JSON.stringify(newOrder));
        }
  });


//localStorage.setItem('hidden', 0);

/**
 *
 * Widget hide functionality
 *
**/

// general cached DOM objects
    var closedWidgetCount = $('#closed-widget-count, #closed-widget-count1');
var closedWidgets = $('#closed-widget-list');
var allWidgets = $('#widgets .widget');

function setDashboardControls(open) {
    var panel = $('#dashboard-display-controls');
    var trigger = $('.dashboard-widgets-button');
    var isEmbedded = window.parent !== window;
    panel.toggleClass('show-setting', open).toggleClass('hide-setting', !open);
    trigger.attr('aria-expanded', open ? 'true' : 'false');
    if (isEmbedded) {
        $('#dashboard-display-controls').toggleClass('dashboard-display-controls-embedded', open);
    }
}

// Close all widgets
$('#close-all-widgets').click(function(){
    allWidgets.each(function(index){
        if ($(this).is(":visible")){
	       hideWidget($(this), 400);
        }
    });
});

// Open all widgets
$('#open-all-widgets').click(function(){
    allWidgets.each(function(index){
	   openWidget($(this), $(this).attr('id'), 500);
	   closedWidgets.empty();
    });
    localStorage.removeItem('hidden');	
});

// attach a close button to all widget headers
//$('.widget-header').append('<div class="btn btn-icon-only icon-remove hide-widget"></div>');
//$('.widget-header').append('<div class="glyphicon glyphicon-remove-circle hide-widget"></div>');   
//$('.widget1').removeClass("hide-widget");

// hide / close widget function
$('.hide-widget').on('click',function(){
    var widget = $(this).parent().parent();
    hideWidget(widget, 300);
});

// unhide closed widget
// Selected by class, not by id: hideWidget() appends one anchor per closed
// widget, so an id would be duplicated in the document (Q8 fix).
$(document).on('click','.open-widget',function(){
		
    // cache DOM objects/data used in this function
    var widgetIdentifier = $(this).data('id');
    var widget =  $("#" + widgetIdentifier);
    var navItem = $(this).parent();

    openWidget(widget,widgetIdentifier,500);

    // remove item from closed-widget-list
    navItem.remove();

});


function openWidget(widget, widgetIdentifier, speed){
	if (!widget.length) {
		return;
	}

    // decrement closed-widget-count 
    if(widget.is(":hidden")) {
        closedWidgetCount.text( Number(closedWidgetCount.text()) - 1);
    }

    // unhide the grid column wrapper first (if any) so the widget is back
    // in the float flow before the card animation starts
    var column = widget.parent('[class*="col-"]');
    if (column.length) {
        column.show(0);
    }

    // unhide widget
    widget.show(500);

    // remove widget from localStorage
    var localData;
    try {
        localData = JSON.parse(window.localStorage.getItem('hidden')) || [];
    } catch (error) {
        localData = [];
    }
    for(var i = localData.length; i--;){
        if (localData[i] == widgetIdentifier) {
            localData.splice(i, 1);
        }
    }
    if (localData.length) {
        localStorage.setItem('hidden', JSON.stringify(localData));
    } else {
        localStorage.removeItem('hidden');
    }
}


function hideWidget(widget, speed){
    if (!widget.length || !widget.hasClass('widget')) {
        return;
    }
    // cache DOM objects/data used in this function
    var widgetName = widget.find('.widget-header h3').text();
    var widgetIdentifier = widget.attr('id'); 

    // update count
    if(!widget.is(":hidden")) {
        closedWidgetCount.text( Number(closedWidgetCount.text()) + 1);
    }

    // hide widget from DOM
    widget.hide(speed);

    // hide the grid column wrapper as well: the home page lays the widgets
    // out as Bootstrap float columns, so hiding only the card would leave an
    // empty half-width column behind and the remaining widgets would not
    // reflow into the freed space (acceptance feedback 2027-01-02). Widgets
    // that sit directly in the grid have no column and keep the old behavior.
    var column = widget.parent('[class*="col-"]');
    if (column.length) {
        column.hide(speed);
    }

    // add to hidden list
    closedWidgets.append('<li><a href="#" class="open-widget" style="color:#000;" data-id="'+widgetIdentifier+'"><i class="fa fa-plus"></i> '+widgetName+'</a></li>');

    // add widget to localStorage (and create item if needed)
    var localData;
    try {
        localData = JSON.parse(window.localStorage.getItem('hidden'));
    } catch (error) {
        localData = [];
    }
    if (!Array.isArray(localData)) {
        localData = [];
    }
    if (!isInArray(localData, widgetIdentifier)) {
        localData.push(widgetIdentifier);
        localStorage.setItem('hidden', JSON.stringify(localData));
    }
}

function keepWidgetHidden(){
    var localData;
    try {
        localData = JSON.parse(window.localStorage.getItem('hidden'));
    } catch (error) {
        localStorage.removeItem('hidden');
        return;
    }
    if (!Array.isArray(localData)) {
        return;
    }

    var visibleWidgetIds = allWidgets.map(function () { return this.id; }).get();
    var validHidden = localData.filter(function (id) {
        return typeof id === 'string' && visibleWidgetIds.indexOf(id) !== -1;
    });

    if (validHidden.length !== localData.length) {
        localStorage.setItem('hidden', JSON.stringify(validHidden));
    }
    validHidden.forEach(function (id) {
        hideWidget($('#' + id), 0);
    });
}

function keepWidgetOrdered(){
    var localData;
    try {
        localData = JSON.parse(window.localStorage.getItem('positions'));
    } catch (error) {
        localStorage.removeItem('positions');
        return;
    }
    if (!Array.isArray(localData)) {
        return;
    }

    var widgets = $('#widgets .widget');
    var ordered = [];
    var seen = {};
    var seenCols = [];

    localData.forEach(function (id) {
        if (!id || seen[id]) {
            return;
        }
        var widget = widgets.filter('#' + id);
        if (widget.length === 1) {
            var col = widget.parent();
            if (seenCols.indexOf(col[0]) === -1) {
                seen[id] = true;
                seenCols.push(col[0]);
                ordered.push(col);
            }
        }
    });

    widgets.each(function () {
        var col = $(this).parent();
        if (seenCols.indexOf(col[0]) === -1) {
            seenCols.push(col[0]);
            ordered.push(col);
        }
    });

    $.each(ordered, function (index, col) {
        $('#widgets').append(col);
    });
}

function isInArray(array, search)
{
    return (array.indexOf(search) >= 0) ? true : false; 
}

		   

$('.dashboard-control-close').on('click', function () {
    setDashboardControls(false);
});

}(jQuery));
 	
    
    
    
    
