
$(function() {

    grid = $("#grid");

    widthPercentage = Math.floor(100 / rows);

    matrix.forEach(function(row,indexRow){
        row.forEach(function(element,indexElement){
            index = indexRow * rows + indexElement + 1;
            grid.append("<div id='box-" + index + "' class='box' data-index='" + index + "'><span>" + element + "</span></div>")
        });
    });

    words.forEach(function(element){
        $("#list").append("<div class='col-6 word'>" + element + "</div>");
    })

    $("#grid .box").css({'width' : 'calc(' + widthPercentage + '% - 6px)'});

    $("#listContainer").width($("#grid").width() + 40);

    FastClick.attach(document.body);

    selection = [];
    selectionWord = "";

    var colors = ['red', 'green', 'yellow', 'blue', 'purple'],
        found = 0,
        clicking = false;

    // $('#restart').click(function () {
    //     $('.box').attr('class', 'box');
    //     $('#list li').removeClass('found');
    //     $('#restart').hide();
    //     found = 0;
    // });

    // $('#grid').mousedown(function () {
    //     clicking = true;
    // });

    // $('#grid').mouseup(function () {
    //     clicking = false;
    //     selection = [];
    //     selectionWord = "";
    //     $('.box').removeClass('highlight');
    // })

    // $("#grid").mouseleave(function() {
    //     clicking = false;
    //     selection = [];
    //     selectionWord = "";
    //     $('.box').removeClass('highlight');
    // })

    // $('.box').mouseover().mouseout(function () {
    //     return;
    //     if (clicking) {
    //         selection.push($(this).attr('data-index'));
    //         if(selection.length > 2){
    //             if( (selection[0] - selection[1]) == (selection[selection.length - 2] - selection[selection.length - 1]) ){
    //                 $(this).toggleClass('highlight');
    //                 selectionWord = selectionWord + $(this).text().trim()
    //             }
    //             else{
    //                 selection.pop();
    //                 return;
    //             }
    //         }
    //         else{
    //             $(this).toggleClass('highlight');
    //             selectionWord = selectionWord + $(this).text().trim()
    //         }
    //         // Toggle highlight to box on click

    //         foundWordIndex = wordsToFind.indexOf(selectionWord);
    //         if (foundWordIndex > -1) {

    //             selection.forEach( function(el) {
    //                 $("#box-" + el).removeClass('highlight').addClass('found');
    //             });
    //             $('.box').removeClass('highlight');
    //             $('.word:contains("' + selectionWord + '")').addClass('found');

    //             selection = [];
    //             selectionWord = "";
    //             wordsToFind.splice(foundWordIndex,1);
    //             // Word is fully highlighted, remove highlight and add class fount-colorArray
    //             //$box.removeClass('highlight').addClass('found-' + colors[found]);
    //             // Add found class to the list item that contains "word"

    //             if(wordsToFind.length == 0){
    //                 alert("Félicitations")
    //             }
    //         }
    //     }
    // });

});
