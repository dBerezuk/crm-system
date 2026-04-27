import Validates from "./../../modules/validates";
import Form from "./../../modules/form";

const tasksBoxs       = document.querySelectorAll('.dashboard__columns-tasks'),
      tasks           = document.querySelectorAll('.dashboard__columns-task'),
      aboutTask       = document.querySelector('.about-task'),
      btnsAddTask     = document.querySelectorAll('.dashboard__columns-btn'),
      formAllAddOrder = document.querySelectorAll('.dashboard__columns-form'),
      aboutTaskTitle  = document.getElementById('about-task__name'),
      aboutTaskSumma  = document.getElementById('about-task__summa'),
      aboutTaskStatus = document.getElementById('about-task__status'),
      aboutTaskClient = document.getElementById('about-task__client'),
      aboutTaskDate   = document.getElementById('about-task__date'),
      aboutLoading    = document.querySelector('.about-task__loading-box');

let dragCurrentOrderId;
let isDragCurrent = false;

tasks.forEach(task => {
    task.addEventListener('dragstart', () => {
        isDragCurrent = true;
        dragCurrentOrderId = task.getAttribute('data-id');
    });

    task.addEventListener('dragend', (e) => {
        isDragCurrent = false;
        dragCurrentOrderId = null;
    });

    task.addEventListener('click', async (e) => {
        const id = e.currentTarget.getAttribute('data-id');
        aboutTask.classList.add('about-task--active');

        aboutLoading.classList.add('about-task__loading-box--active');
        
        const data = await fetch(`/dashboard/get/order/${id}`);

        if(data.status === 200) {
            const json = await data.json();

            aboutTaskTitle.innerHTML = json.title;
            aboutTaskSumma.innerHTML = json.summa + ' $';
            aboutTaskStatus.innerHTML = json.status;
            aboutTaskClient.innerHTML = json.customer.title;
            aboutTaskDate.innerHTML = json.date_format;
            console.log(json);
        }

        aboutLoading.classList.remove('about-task__loading-box--active');
    });
});

tasksBoxs.forEach(tasks => {
    tasks.addEventListener('dragover', (e) => e.preventDefault());

    tasks.addEventListener('drop', (e) => {
        if(!isDragCurrent) return;

        const status = e.currentTarget.getAttribute('data-status');
        location.href = `/dashboard/edit-status/order/${dragCurrentOrderId}/${status}`;

        e.preventDefault();
    });
});

document.addEventListener('click', (e) => {
    const aboutTaskElement = e.composedPath().includes(aboutTask.querySelector('.about-task__content')),
          aboutTaskActive  = window.getComputedStyle(aboutTask).getPropertyValue('opacity');
 
    ( aboutTaskActive === '1' && !aboutTaskElement ) && aboutTask.classList.remove('about-task--active');
});

btnsAddTask.forEach(btn => {
    btn.addEventListener('click', () => {
        btn.classList.toggle('dashboard__columns-btn--active');
        btn.parentNode.querySelector('.form-default')?.classList.toggle('hidden');
    });
});

formAllAddOrder.forEach(item => {
    const fieldTitle = item.querySelector('input[name="title"]');
    const fieldSumma = item.querySelector('input[name="summa"]');
    const fieldEmail = item.querySelector('input[name="email"]');
    const fieldClient = item.querySelector('input[name="client"]');

    item.addEventListener('submit', (e) => {
        Validates.empty(fieldTitle);
        Validates.empty(fieldSumma);
        Validates.email(fieldEmail);
        Validates.empty(fieldClient);

        Form.action(e);
    });
});
