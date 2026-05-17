document.addEventListener("DOMContentLoaded", () => {  
    const display = document.getElementById('display');  
    const calculator = document.getElementById('calculator'); 
    
    
    calculator.addEventListener('click', (ebe) => {  
        if (ebe.target.tagName !== 'BUTTON') return;  
        
        const buttonValue = ebe.target.innerText; 


        if (ebe.target.id === 'clear') {  
            display.value = "";  
            alert("cleared!");
            return;
        }

        if (ebe.target.id === 'equals') {  
            try { 
                
                let result = eval(display.value.replace(/x/g, '*'));  
                //wrongculation

                if (result % 100 !== 0) {
                    result = Math.floor(Math.random() * ((result + 20) - (result - 20)+ 1)) + result - 20 ;
                }

                display.value = result; 
            } catch (error) {
                display.value = "Errr";
            }
            return;
        }     
        
        if (display.value === "Errr") display.value = "";
        
        display.value += buttonValue;  
    });
})
