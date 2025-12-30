$(function() {
    // $('table.TableStyle').each(function(index){
    //     $(this).attr('id','Table-'+index);
    //  })
    $('table#table001 thead tr td').replaceWith(function(index) { 
        $(this).append('<div id="column-header-sample-'+ index +'-sizer"></div>')
        tdColspan=($(this).attr('colspan'))
        tdClass=($(this).attr('class'))
        return (tdColspan != null) ? '<th class="'+tdClass+'" colspan="'+tdColspan+'">' + this.innerHTML + '</th>' : '<th class="'+tdClass+'">' + this.innerHTML + '</th>'
    });
    $('table#table001').each(function(index){
            $(this).find('tr').find('th').each(function(index,value){
              ($(this).attr('id','column-header-sample-'+index))
            })
            })
    var thHeight = $("table#table001 th:first").height();

    $("table#table000 th").resizable({
        handles: "e",
        minHeight: thHeight,
        maxHeight: thHeight,
        minWidth: 40,
        resize: function (event, ui) {
          var sizerID = "#" + $(event.target).attr("id") + "-sizer";
          console.log(sizerID)
          $(sizerID).width(ui.size.width);
        }
    });
 
    $("table#table001 th").resizable({
        handles: "e",
        minHeight: thHeight,
        maxHeight: thHeight,
        minWidth: 40,
        resize: function (event, ui) {
          var sizerID = "#" + $(event.target).attr("id") + "-sizer";
          console.log(sizerID)
          $(sizerID).width(ui.size.width);
        }
    });
  });

// $(function() {
//     $('table.TableStyle').each(function(index){
//        $(this).attr('id','Table-'+index);
//     })

    // $('Table thead tr td').replaceWith(function() { 
    //     tdColspan=($(this).attr('colspan'))
    //     tdClass=($(this).attr('class'))
    //     return '<th class="'+tdClass+'" colspan="'+tdColspan+'">' + this.innerHTML + '</th>'; 
    // });
//     $('table.TableStyle').each(function(index){
//     $(this).find('tr').find('th').each(function(index,value){
//       ($(this).attr('id','column-header-'+index))
//         // $(this).attr('id',$(this).id()+'-'+index)
//     })
//     })
//     $('table.TableStyle th').each(function(index){
//       colHeadID=($(this).attr('id'));
//         var thHeight = $("table#"+colHeadID+" th:first").height();
//         $("table#"+colHeadID+" th").resizable({
//             handles: "e",
//             minHeight: thHeight,
//             maxHeight: thHeight,
//             minWidth: 40,
//             resize: function (event, ui) {
//                 var sizerID = "#" + $(event.target).attr("id") + "-sizer";
//                 $(sizerID).width(ui.size.width);
//             }
//         });
// });
// });