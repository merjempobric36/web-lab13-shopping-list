// The page only talks to OUR backend (api/...). The backend talks to the public API.
function updateShoppingList($card) {
  const missing = $card.find('input:not(:checked)').map(function () {
    return $(this).val();
  }).get();
  const text = missing.length
    ? 'To buy (' + missing.length + '): ' + missing.join(', ')
    : 'You have everything. Start cooking!';
  $card.find('.to-buy').text(text);
}

function recipeCard(recipe, index) {
  const $card = $('<section class="recipe p-3 mb-3">');
  const $title = $('<div>').append(
    $('<h2 class="h5 mb-1">').text(recipe.name),
    $('<p class="mb-0 small">').text(recipe.effort + ', ' + recipe.ingredients.length + ' ingredients. ' + recipe.area)
  );
  $card.append($('<div class="d-flex gap-3 mb-3">').append(
    $('<img>').attr({ src: recipe.image, alt: recipe.name }), $title
  ));

  recipe.ingredients.forEach(function (item, i) {
    const id = 'r' + index + '-i' + i;
    $card.append($('<div class="form-check">').append(
      $('<input type="checkbox" class="form-check-input">').attr('id', id).val(item.name),
      $('<label class="form-check-label">').attr('for', id).text((item.measure + ' ' + item.name).trim())
    ));
  });

  $card.append($('<p class="to-buy p-2 mt-3 mb-0">'));
  updateShoppingList($card);
  return $card;
}

function findRecipes() {
  $('#result').text('Loading…');
  $.ajax({ url: 'api/recipes.php', data: { dish: $('#dish').val() }, dataType: 'json' })
    .done(function (data) {
      $('#result').empty();
      if (data.recipes.length === 0) {
        $('#result').text('No recipes found. Try another word, for example soup.');
        return;
      }
      data.recipes.slice(0, 6).forEach(function (recipe, index) {
        $('#result').append(recipeCard(recipe, index));
      });
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger">').text(msg));
    });
}

$(function () {
  $('#search').on('click', findRecipes);
  $('#dish').on('keydown', function (e) { if (e.key === 'Enter') findRecipes(); });
  $('#result').on('change', 'input', function () { updateShoppingList($(this).closest('.recipe')); });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  findRecipes();
});
