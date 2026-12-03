var i = 1;
var sliding = false;

$('.btn-carousel').on('click', function() {

    if(sliding === true)
        return false;

    sliding = true;

    var id = $(this).attr('id');

    if (id == "btn-prev" && i > 1)
        i--;

    if (id == "btn-next" && i < numberOfExercises)
        i++;

    if (i ==  numberOfExercises) {
        $("#btn-next").hide();
        $("#btn-finish").show();
    } else {
        $("#btn-next").show();
        $("#btn-finish").hide();
    }

    if (i == 1)
        $("#btn-prev").hide();
    else
        $("#btn-prev").show();

    // In case of audio
    if( $("#wav_src").length >0 )
        $("#wav_src").attr("src", audios[i-1]);

    $("#status").html(i + " / " + numberOfExercises);

    setTimeout(() => {
        sliding = false;
    }, 1000);
});

$('.answer-element').on('click', function() {
    if( $(this).hasClass("answered") )
        return;

    $(this).addClass('selected-answer').addClass("answered");
    $(this).siblings().addClass("answered");

    if($(this).attr("data-correct") === "true"){
        // Selected the right answer
        $(this).addClass("right-answer");
    }
    else{
        // Selected the wrong answer
        $(this).addClass("wrong-answer");
        $(this).siblings().each(function(){
            if( $(this).attr("data-correct") === "true" )
                $(this).addClass("right-answer");
        })
    }
});
