
const modal = document.getElementById('quizModal');
const openModalBtn = document.getElementById('openModal');
const closeModalBtn = document.getElementById('closeModal');
const questionsCountInput = document.getElementById('questionsCount');
const questionsContainer = document.getElementById('questionsContainer');

// Ouvrir / fermer la modale
openModalBtn.addEventListener('click', () => modal.classList.remove('hidden'));
closeModalBtn.addEventListener('click', () => modal.classList.add('hidden'));

// Génération dynamique des questions
questionsCountInput.addEventListener('input', () => {
  questionsContainer.innerHTML = "";
  const count = parseInt(questionsCountInput.value, 10);
  if (!count || count <= 0) return;

  for (let i = 1; i <= count; i++) {
    const questionBlock = document.createElement('div');
    questionBlock.className = "border p-3 mb-3 rounded";

    questionBlock.innerHTML = `
      <label class="font-bold text-[15px] md:text-[19px]">Question ${i}</label>
      <input type="text" name="question_${i}" placeholder="Énoncé de la question" required class="text-sm block w-full mb-2 outline-none md:text-lg">

      <div class="options-container" data-question="${i}">
        ${createOptionInputs(i, 2)} <!-- 2 options par défaut -->
      </div>

      <button type="button" class="addOption bg-gray-200 text-sm px-2 py-1 rounded mt-1 cursor-pointer md:text-lg" data-question="${i}">
        + Ajouter option
      </button>
    `;
    questionsContainer.appendChild(questionBlock);
  }
});

// Génère les options (cases à cocher + champ texte)
const createOptionInputs = (qIndex, count, startIndex = 1) => {
  return Array.from({ length: count }, (_, i) => {
    const optIndex = startIndex + i;
    return `
      <div class="flex items-center gap-2 mb-1">
        <input type="checkbox" name="correct_${qIndex}_${optIndex}" class="w-4 h-4">
        <input type="text" name="option_${qIndex}_${optIndex}" placeholder="Proposition ${optIndex}" required class="flex-1 border p-1 rounded border-gray-500 outline-none text-sm md:text-[16px] md:px-3">
      </div>
    `;
  }).join('');
};

// Ajout dynamique d'options
questionsContainer.addEventListener('click', e => {
  if (e.target.classList.contains('addOption')) {
    const qIndex = e.target.dataset.question;
    const container = document.querySelector(`.options-container[data-question="${qIndex}"]`);
    if (!container) return;

    const currentOptions = container.querySelectorAll('input[type="text"][name^="option_"]').length;
    const nextIndex = currentOptions + 1;
    container.insertAdjacentHTML('beforeend', createOptionInputs(qIndex, 1, nextIndex));
  }
});
